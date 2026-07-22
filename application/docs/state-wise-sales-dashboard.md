# State-wise Sales Dashboard Documentation

## Overview

The State-wise Sales Dashboard is a reporting dashboard added to the Assign Panel. It provides lead and sales analytics grouped by Lead Source for a selected Indian State or Union Territory.

The dashboard follows the existing Assign Panel Employee Dashboard pattern, but replaces the employee filter with a State / Union Territory filter.

## Dashboard Location

Sidebar menu:

`Assign Panel > State-wise Sales Dashboard`

Browser route:

```text
/lenappre2/assign/state_sales_dashboard
```

Filtered form submit route:

```text
/lenappre2/assign/state_sales_dashboard_data
```

## Files Added or Modified

### Controller

```text
lenappre2/application/controllers/Assign.php
```

Added methods:

```php
state_sales_dashboard()
state_sales_dashboard_data()
```

Purpose:

- Loads the default dashboard for the current month.
- Handles submitted filters for state, start date, and end date.
- Passes state list, selected filters, dashboard rows, and summary totals to the view.

### Model

```text
lenappre2/application/models/Adminmodel.php
```

Added methods:

```php
state_sales_dashboard_rows($state_id, $sdate, $edate)
state_sales_dashboard_summary($rows)
```

Purpose:

- Reads lead data from the existing `leads` table.
- Joins existing `lead_source`, `state`, and `lead_action` tables.
- Aggregates counts source-wise.
- Builds overall summary totals for dashboard cards and table footer.

### View

```text
lenappre2/application/views/assign/state_sales_dashboard.php
```

Purpose:

- Displays filters.
- Shows management summary cards.
- Displays a Lead Source wise reporting table.
- Enables DataTables export actions: copy, CSV, Excel, PDF, and print.

### Sidebar

```text
lenappre2/application/views/includes/sidebar-assign.php
```

Added menu item:

```text
State-wise Sales Dashboard
```

## Data Source

The dashboard uses existing CRM/CRE lead data. No duplicate state data was created.

Primary tables:

```text
leads
lead_source
state
lead_action
```

Important fields:

| Table | Field | Purpose |
| --- | --- | --- |
| `leads` | `lead_id` | Unique lead identifier |
| `leads` | `lead_state` | State ID for the lead |
| `leads` | `lead_source` | Lead source ID or source label |
| `leads` | `lead_date` | Date filter field |
| `leads` | `lead_cre_accept` | Used for Not Accepted count |
| `leads` | `lead_excel` | Used with Not Accepted count |
| `leads` | `lead_demo_done` | Used for Demo Visited / Demo Pending |
| `leads` | `lead_closed` | Used for Closed count |
| `leads` | `lead_sale_done` | Used for Sale Done count |
| `lead_source` | `ls_id` | Lead source ID |
| `lead_source` | `ls_name` | Lead source display name |
| `state` | `state_id` | State ID |
| `state` | `state_name` | State display name |
| `lead_action` | `action_lead_id` | Lead action relation |
| `lead_action` | `action_id` | Used to count follow-ups/actions |

## Filters

### State / Union Territory

The dropdown includes:

- `All States - Source wise Leads`
- `All States - State wise Leads`
- 28 Indian states
- 8 Union Territories

When `All States - Source wise Leads` is selected, the dashboard aggregates data across all available lead states and groups rows by Lead Source.

When `All States - State wise Leads` is selected, the dashboard aggregates data across all sources and groups rows by State.

When a specific state is selected, the dashboard filters leads by `leads.lead_state`.

If a state name from the required India list does not have a matching row in the database `state` table, the option still appears and is filtered by `state.state_name`.

### Start Date

Filters records where:

```sql
leads.lead_date >= selected_start_date
```

### End Date

Filters records where:

```sql
leads.lead_date <= selected_end_date
```

### Default Date Range

On first load, the dashboard uses the current month:

```php
date('Y-m-01')
date('Y-m-t')
```

## Dashboard Metrics

Each table row represents one Lead Source, except in `All States - State wise Leads` mode where each row represents one State.

Lead sources are loaded from the existing `lead_source` table and are not hardcoded. Leads with missing or unusual source values are also grouped under a readable label.

Lead source grouping is case-insensitive and trims extra spaces. For example, `ivr`, `IVR`, and ` IVR ` are reported as one source row, using the configured display name from `lead_source` when available.

Columns:

| Column | Meaning |
| --- | --- |
| Lead Source / State | Source name in source-wise mode, or state name in state-wise mode |
| Total Leads | Total leads in selected state/date range |
| Not Accepted | Leads where `lead_cre_accept = 0` and `lead_excel = 1` |
| Demo Visited | Leads where `lead_demo_done = 1` |
| Demo Pending | Open leads where `lead_demo_done = 0`, `lead_closed = 0`, and `lead_sale_done = 0` |
| Closed | Leads where `lead_closed = 1` and `lead_sale_done = 0` |
| Sale Done | Leads where `lead_sale_done = 1` |
| Follow Up 1 | Leads with exactly 1 related `lead_action` row |
| Follow Up 2 | Leads with exactly 2 related `lead_action` rows |
| Follow Up 3 | Leads with exactly 3 related `lead_action` rows |
| Follow Up 4 | Leads with exactly 4 related `lead_action` rows |
| Follow Up 5 | Leads with exactly 5 related `lead_action` rows |
| Follow Up 6 | Leads with exactly 6 related `lead_action` rows |
| Follow Up >6 | Leads with more than 6 related `lead_action` rows |
| No Follow Up | Open leads with 0 related `lead_action` rows |

## Summary Cards

The page displays quick management summary cards above the table:

- State
- Total Leads
- Sale Done
- No Follow Up

These values are calculated from the same filtered rows shown in the dashboard table.

## Export Functionality

The dashboard uses DataTables buttons, consistent with the existing Employee Dashboard.

Available exports:

- Copy
- CSV
- Excel
- PDF
- Print

Exports include the selected report/state label and date range in the exported title/message area, and downloaded filenames include the selected report label plus date range.

The export buttons are initialized in:

```text
lenappre2/application/views/assign/state_sales_dashboard.php
```

## Lead Source Handling

The model builds source labels using this fallback logic:

1. If `leads.lead_source` is empty, null, or `0`, show `Not Specified`.
2. If `leads.lead_source` is numeric but does not match `lead_source.ls_id`, show `Unknown Source (#ID)`.
3. If `lead_source.ls_name` is missing and `leads.lead_source` has text, show the raw source value.
4. Otherwise, show `lead_source.ls_name`.

This avoids hardcoding lead source names and keeps the report compatible with new campaign sources.

The final dashboard grouping uses a normalized key:

- Leading and trailing spaces are removed.
- Multiple spaces are collapsed into one.
- Source names are compared in lowercase.
- The displayed label remains user-friendly, for example `IVR`.

## Implementation Notes

The dashboard does aggregation in the model instead of running many count queries inside the view. This is more maintainable than the existing Employee Dashboard pattern and reduces repeated query logic in the HTML layer.

The model first gets filtered leads with follow-up counts, then builds source-wise metric totals in PHP. This allows the follow-up bucket logic to be clear and keeps the view simple.

The dashboard hides configured lead sources that have zero matching leads in the selected state/date range, so management only sees rows with active data.

## Verification Performed

PHP syntax checks were run successfully for:

```text
lenappre2/application/controllers/Assign.php
lenappre2/application/models/Adminmodel.php
lenappre2/application/views/includes/sidebar-assign.php
lenappre2/application/views/assign/state_sales_dashboard.php
```

Commands used:

```bash
php -l lenappre2/application/controllers/Assign.php
php -l lenappre2/application/models/Adminmodel.php
php -l lenappre2/application/views/includes/sidebar-assign.php
php -l lenappre2/application/views/assign/state_sales_dashboard.php
```

## Suggested Manual QA

1. Login to the Assign Panel.
2. Open `State-wise Sales Dashboard` from the sidebar.
3. Confirm the page loads with current month data.
4. Select `All States`, choose a date range, and submit.
5. Select a specific state, choose a date range, and submit.
6. Confirm Lead Source rows display correctly.
7. Confirm summary cards match table totals.
8. Test CSV or Excel export.
9. Compare a few counts against raw lead records for one state and date range.

## Future Improvements

Possible enhancements:

- Add clickable drill-down links from each count to the matching lead list.
- Add state-wise comparison chart for `All States`.
- Add conversion percentage by Lead Source.
- Add revenue value if order/transport revenue should be included in this dashboard.
- Add server-side pagination if the lead volume becomes very large.
