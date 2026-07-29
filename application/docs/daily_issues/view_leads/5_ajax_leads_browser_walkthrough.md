# CRE Leads Browser: complete request flow

This document explains the new CRE **View Leads** page from the moment a user
opens it until the table shows data. The page uses CodeIgniter, PHP, jQuery,
Bootstrap, and DataTables with server-side AJAX.

## The files and their responsibilities

| File | Responsibility |
| --- | --- |
| `application/controllers/Cre.php` | Receives URLs, checks the signed-in employee, calls models, selects the response type (HTML or JSON). |
| `application/models/Cre_leads_model.php` | Contains the SQL Query Builder code for lead counts, filtering, search, sorting, and paging. |
| `application/models/Adminmodel.php` | Supplies related customer, transport, follow-up, and closing-reason data. |
| `application/views/cre/view_leads.php` | Small configuration wrapper for the standard "all leads" screen. |
| `application/views/cre/_leads_browser.php` | HTML table, Bootstrap shared modals, CSS, and browser-side JavaScript. |

## The two different kinds of request

The browser makes two kinds of request. They have different jobs.

1. **Normal page request**: `GET /cre/my_leads` returns HTML. It builds the
   page layout, table headings, filters, modals, JavaScript, and initial status
   counts.
2. **AJAX data request**: `GET /cre/leads_data?...` returns JSON only. It
   supplies the actual lead rows that DataTables puts into the empty table.

The important idea is: `my_leads()` does **not** send every lead to the page.
It only sends the page shell. `leads_data()` supplies 25 rows at a time after
the browser has loaded the page.

## 1. User opens View Leads

The user clicks View Leads and the browser requests:

```text
GET /cre/my_leads
```

CodeIgniter maps the URL to this controller method in `Cre.php`:

```php
public function my_leads()
```

Before that method runs, the controller constructor runs. It loads the session,
checks `emp_id`, loads `Adminmodel`, and loads the new model under this name:

```php
$this->load->model('Cre_leads_model', 'cre_leads_model');
```

The second parameter is an alias. It lets every method in the controller use:

```php
$this->cre_leads_model
```

instead of the longer class name.

## 2. `my_leads()` builds only the page shell

`my_leads()` reads the currently logged-in employee ID from the session:

```php
$emp_id = (int) $this->session->userdata('emp_id');
```

It then asks for five small counts:

```php
'counts' => $this->cre_leads_model->get_status_counts($emp_id)
```

and asks `Adminmodel` for closing reasons required by the Close Lead modal:

```php
'reason' => $this->adminmodel->get_close_reasons()
```

The `$data` array is passed to both the sidebar and `view_leads.php`:

```php
$this->load->view('includes/sidebar-cre', $data);
$this->load->view('cre/view_leads', $data);
```

At this point PHP returns HTML to the browser. It does **not** query or render
all leads.

## 3. `view_leads.php` selects the browser configuration

`view_leads.php` creates a `$cfg` array. The key line is:

```php
'ajax' => 'cre/leads_data'
```

It means this screen gets table rows from the `Cre::leads_data()` controller
method. It then loads `_leads_browser.php` and passes it:

```php
cfg, mode, counts, reason
```

## 4. `_leads_browser.php` reaches the browser

The view produces:

- the status chips (All, Open, Sale Done, Demo Requested, Closed);
- an initially empty `<tbody>` inside `<table id="leadsTable">`;
- three reusable Bootstrap modals;
- links to jQuery, Bootstrap, DataTables, and application JavaScript;
- an inline JavaScript block.

PHP converts the configuration into JavaScript values. For example:

```js
var BASE = 'http://localhost/himajal_localdev/';
var AJAX = BASE + 'cre/leads_data';
```

The exact base URL depends on `base_url()` in the CodeIgniter configuration.

## 5. When DataTables starts

The browser downloads the scripts in this order, including jQuery and then
`jquery.dataTables.min.js`. After the HTML is parsed, the inline script runs.

This line starts DataTables:

```js
dt = $('#leadsTable').DataTable(common);
```

It means: find the table whose id is `leadsTable`, turn it into a DataTable,
and save the created DataTables object in variable `dt`.

The `common` configuration contains:

```js
common.serverSide = true;
common.ajax = { url: AJAX, type: 'GET', data: function (d) { ... } };
```

`serverSide: true` tells DataTables that the complete dataset stays in MySQL;
the browser must request the current page from the server. **DataTables itself
calls `leads_data()` automatically** as part of creating the table. No PHP
method directly calls `leads_data()`.

## 6. Initial AJAX request

Immediately after `.DataTable(common)` runs, DataTables creates its first GET
request. With the default table state, it is effectively:

```text
GET /cre/leads_data?draw=1&start=0&length=25&q=&status=&order_by=lead_id&order_dir=desc
```

The JavaScript callback that produces those parameters is:

```js
data: function (d) {
  return {
    draw: d.draw,
    start: d.start,
    length: d.length,
    q: state.q,
    status: state.status,
    order_by: state.order_by,
    order_dir: state.order_dir
  };
}
```

`draw` is a DataTables request number. It protects the page from showing an
older response after a newer search request. `start=0` means the first row;
`length=25` means 25 rows.

## 7. CodeIgniter calls `Cre::leads_data()`

The URL `/cre/leads_data` maps by CodeIgniter convention to:

```php
class Cre extends CI_Controller
public function leads_data()
```

That method does the following in order:

1. Reads the signed-in employee ID from the session. It returns `401` JSON if
   the session is absent.
2. Reads `draw`, `start`, `length`, `q`, `status`, `order_by`, and `order_dir`
   from the GET request.
3. Limits page size to 100 rows and allow-lists sort columns. This prevents an
   invalid sort column from being used in SQL.
4. Calls the model for `recordsTotal`, `recordsFiltered`, and the requested
   lead page.
5. Runs three batch lookups for only the displayed lead IDs: customers,
   transports, and latest follow-ups. This avoids one query per lead.
6. Builds the JSON fields expected by the browser, such as `id`, `name`,
   `phone`, `product`, and `f.closed`.
7. Returns JSON using CodeIgniter's output object.

## 8. What `Cre_leads_model` does

The controller does not contain the actual lead SQL. It calls the model.

### `count_all_for_employee($emp_id)`

Returns the number of leads assigned to this employee, without search or a
status filter. DataTables uses it for `recordsTotal`.

### `count_filtered($emp_id, $search, $status)`

Uses the same filter rules as the data query, but returns only the number of
matching rows. DataTables uses it for `recordsFiltered`.

For a search for `9876543210`, `apply_filters()` adds conditions equivalent to:

```sql
WHERE l.lead_emp_id = ?
  AND (
    l.own_name LIKE '%9876543210%'
    OR l.own_phone LIKE '%9876543210%'
    OR l.own_phone2 LIKE '%9876543210%'
    OR l.own_email LIKE '%9876543210%'
    OR l.lead_pro_name LIKE '%9876543210%'
    OR l.lead_id LIKE '%9876543210%'
  )
```

### `get_page(...)`

Selects the requested lead fields and joins human-readable state, city, and
town names. It calls the same `apply_filters()` method, sorts the result, and
applies SQL pagination equivalent to:

```sql
ORDER BY l.lead_id DESC
LIMIT 25 OFFSET 0
```

### `get_status_counts($emp_id)`

Returns the values displayed before DataTables starts:

```php
['total' => 50, 'open' => 20, 'sale' => 10, 'demo_req' => 5, 'closed' => 15]
```

They are calculated once while rendering the initial HTML.

## 9. JSON response and table rendering

The JSON returned by `leads_data()` has this shape:

```json
{
  "draw": 1,
  "recordsTotal": 5000,
  "recordsFiltered": 5000,
  "data": [
    {
      "id": 120,
      "name": "Asha",
      "phone": "9876543210",
      "product": "Water Purifier",
      "f": { "closed": false, "sale": false, "assign": false, "demo": "0" }
    }
  ]
}
```

DataTables receives it and calls the render functions in `_leads_browser.php`:

- `cLead(r)` creates the Lead cell;
- `cProduct(r)` creates the Product cell;
- `cStatus(r)` chooses Open, Sale Done, or Closed;
- `cDemo(r)` chooses demo status;
- `cFollow(r)` creates the follow-up cell;
- `cActions(r)` builds the action buttons.

The `r` argument is one item from the JSON `data` array.

## 10. Search, filter, sort, page change, and refresh

Each interaction changes the JavaScript `state` object and calls this function:

```js
function reload() {
  dt.ajax.reload();
}
```

That causes DataTables to call `leads_data()` again with the new parameters.

| User action | JavaScript state change | Example request effect |
| --- | --- | --- |
| Type in search | `state.q` after a 350 ms pause | `q=9876543210` |
| Click Open | `state.status = 'open'` | `status=open` |
| Change sort | `state.order_by`, `state.order_dir` | `order_by=own_name&order_dir=asc` |
| Change page size | `dt.page.len(...)` | `length=50` |
| Move to page 2 | Managed by DataTables | `start=25` |
| Click Refresh | no state change | repeats current request |

### Clicking a table column heading to sort

The sortable headings are **Lead**, **Product**, **Status**, **Demo**, and
**Last Follow Up**. Each has a `data-order` value, for example:

```html
<th class="lb-sort" data-order="lead_id">Lead</th>
```

When a heading is clicked, JavaScript changes `state.order_by` and toggles
`state.order_dir` between `asc` and `desc`. It then calls `dt.ajax.reload()`,
so DataTables makes another request to `leads_data()` with the selected sort.
The arrow in the heading indicates the active direction.

For example, clicking **Lead** while its current order is descending sends the
next request with:

```text
order_by=lead_id&order_dir=asc
```

The controller only accepts known sort keys. The model maps those safe keys to
database columns. `Last Follow Up` is sorted using the latest `action_date` in
`lead_action` for each lead. The dropdown sort control and the clickable
headings both use the same state and server-side query.

## 11. Shared modals

`_leads_browser.php` contains one Close, one Assign, and one Self Demo modal.
When the user clicks an action button, its `data-id`, `data-name`, and
`data-modal` attributes identify the selected lead. JavaScript fills the one
modal's form action and hidden `lead_id`, then opens it. The modal form uses a
normal form submission to the existing Cre controller method; this action is
not an AJAX update.

## 12. `leads_ping()` and errors

`leads_ping()` returns:

```json
{"engine": true}
```

It is not part of successful data loading. It runs only inside DataTables'
`error` callback after `leads_data()` fails. It lets the view distinguish a
missing controller endpoint from an existing endpoint whose SQL query failed.

## 13. CSV export flow

The yellow **Export CSV** button is optional; it does not affect loading,
searching, or editing the table. It is configured in `view_leads.php`:

```php
'export' => 'cre/leads_export'
```

### What happens when the user clicks Export CSV

The browser-side click handler in `_leads_browser.php` first updates the link
with the table's current state:

```js
this.href = EXPORT
  + '?q=' + encodeURIComponent(state.q)
  + '&status=' + encodeURIComponent(state.status)
  + '&order_by=' + state.order_by
  + '&order_dir=' + state.order_dir;
```

For example, after searching for a number and selecting Open, the normal
browser download request is equivalent to:

```text
GET /cre/leads_export?q=9876543210&status=open&order_by=lead_id&order_dir=desc
```

This is deliberately a **normal browser download**, not an AJAX/DataTables
request. The browser receives a file and opens its Save/Download behavior.

### `Cre::leads_export()`

The new `leads_export()` method in `Cre.php`:

1. Gets the signed-in employee ID. If the session is missing, it redirects to
   login.
2. Reads `q`, `status`, `order_by`, and `order_dir` from the URL.
3. Uses the same sort allow-list as `leads_data()`.
4. Calls `Cre_leads_model::get_export_rows()`.
5. Writes a CSV header plus one CSV row for each matching lead.
6. Sends download headers with a timestamped file name such as
   `leads-2026-07-29-143000.csv`.

The CSV begins with a UTF-8 BOM. This helps Microsoft Excel display Indian
language text correctly when the downloaded CSV is opened directly.

### `Cre_leads_model::get_export_rows()`

`get_export_rows()` selects all matching leads; unlike `get_page()`, it does
not apply `LIMIT` or `OFFSET`. It calls the same private `apply_filters()`
method used by the DataTables count/page methods. Therefore the export follows
the same employee restriction, text search, and status rules as the table.

The CSV includes these columns:

```text
Lead ID, Name, Phone, Secondary Phone, Email, Product,
Status, Demo Status, Lead Date, State, City, Town,
Address, Pincode, Lead Source, Using Water Purifier,
Old Brand, Lead Type, Close Reason, Demo Remark, Remark
```

The export currently downloads **all matching results**, not only the 25 rows
visible on the current table page. For example, searching for `Asha` may show
25 rows on page one but export all 80 matching Asha leads.

## One-screen flow summary

```text
User opens /cre/my_leads
  -> Cre::my_leads()
  -> Cre_leads_model::get_status_counts()
  -> PHP sends HTML + JavaScript
  -> browser runs $('#leadsTable').DataTable(common)
  -> DataTables GETs /cre/leads_data
  -> Cre::leads_data()
  -> Cre_leads_model::count_*() and get_page()
  -> MySQL returns rows
  -> controller returns JSON
  -> DataTables calls render functions and displays 25 rows
```

## Practical debugging order

1. Open View Leads while signed in.
2. Browser DevTools -> Network -> select the `leads_data` request.
3. Check its status: 200 is successful; 401 is a lost session; 404 means the
   controller method is absent; 500 means PHP/SQL failed.
4. Read its Response tab. A successful response contains `draw`,
   `recordsTotal`, `recordsFiltered`, and `data`.
5. If the response is 500, enable CodeIgniter logging temporarily and read the
   PHP/SQL error before changing query code.
