<?php
/**
 * Shared CRE orders browser (v4) — included by cre/view_transport.php and
 * cre/view_transport_between_dates.php (thin wrappers set $cfg).
 * Server-side pages via cre/orders_data/<mode>; lifecycle chips; date range
 * (between mode); expander with logistics detail. Self-contained styling.
 */
$cfg += array('mode' => 'recent', 'range' => null);
if (!isset($counts) || !is_array($counts)) {
    $counts = array('total'=>0,'new'=>0,'packing'=>0,'packed'=>0,'dispatched'=>0,'cancelled'=>0);
}
/* hj-cre-orders v4 */
?>
<div class="page-inner">
  <div id="main-wrapper">

    <div class="pageheader pd-t-25 pd-b-20">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div>
          <h1 class="pd-0 mg-0 tx-20"><?= $cfg['title'] ?></h1>
          <div style="font-size:12px;color:#7C8DA6;margin-top:3px"><?= $cfg['subtitle'] ?></div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button type="button" class="lb-btn" id="lbRefresh">&#8635; Refresh</button>
          <a class="lb-btn lb-btn-gold" id="lbExport" href="#">&#8681; Export CSV</a>
        </div>
      </div>
      <div class="breadcrumb pd-0 mg-0" style="margin-top:6px!important">
        <a class="breadcrumb-item" href="<?= base_url('cre/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
        <span class="breadcrumb-item active"><?= $cfg['title'] ?></span>
      </div>
    </div>

    <?php if ($flash = $this->session->flashdata('message')): ?>
    <div class="alert alert-success" style="border:none;border-radius:12px;background:#16A34A14;color:#15803D;font-weight:600"><?= $flash ?></div>
    <?php endif; ?>

    <div class="lb-chips" id="lbChips">
      <button class="lb-chip is-on" data-status="">All <b><?= $counts['total'] ?></b></button>
      <button class="lb-chip" data-status="new">New <b><?= $counts['new'] ?></b></button>
      <button class="lb-chip" data-status="packing">Packing <b><?= $counts['packing'] ?></b></button>
      <button class="lb-chip" data-status="packed">Packed <b><?= $counts['packed'] ?></b></button>
      <button class="lb-chip" data-status="dispatched">Dispatched <b><?= $counts['dispatched'] ?></b></button>
      <button class="lb-chip" data-status="cancelled">Cancelled <b><?= $counts['cancelled'] ?></b></button>
    </div>

    <div class="card lb-card">
      <div class="lb-toolbar">
        <div class="lb-search"><span>&#128269;</span>
          <input type="search" id="lbSearch" placeholder="Search order #, consignee, mobile, city&hellip;" autocomplete="off">
        </div>
        <?php if ($cfg['range']): ?>
        <input type="date" class="lb-select" id="lbFrom" value="<?= html_escape($cfg['range'][0]) ?>" title="From date">
        <input type="date" class="lb-select" id="lbTo"   value="<?= html_escape($cfg['range'][1]) ?>" title="To date">
        <button type="button" class="lb-btn" id="lbApply" style="height:38px">Apply</button>
        <?php endif; ?>
        <select id="lbSort" class="lb-select" title="Sort">
          <option value="trans_id:desc">Newest first</option>
          <option value="trans_id:asc">Oldest first</option>
          <option value="t_date:desc">Order date &darr;</option>
          <option value="t_date:asc">Order date &uarr;</option>
        </select>
        <select id="lbLen" class="lb-select"><option value="25">25 / page</option>
          <option value="50">50 / page</option><option value="100">100 / page</option></select>
        <span class="lb-info" id="lbInfo"></span>
      </div>
      <div class="lb-tablewrap">
        <table id="ordersTable" class="lb-table" style="width:100%">
          <thead><tr>
            <th class="lb-th-exp"></th><th>Order</th>
            <th class="lb-hide-sm">Dates</th><th>Status</th>
            <th class="lb-hide-sm">Source</th><th class="lb-th-act">Actions</th>
          </tr></thead>
          <tbody></tbody>
        </table>
        <div class="lb-loading" id="lbLoading"><span class="lb-spin"></span> Loading&hellip;</div>
      </div>
    </div>

  </div>
</div>

</div><!-- /.page-content (opened by includes/sidebar-cre) -->
</div><!-- /.page-container -->

<style>
:root{--lbB:#0060AA;--lbG:#FECC00;--lbInk:#12233F;--lbMut:#64748b;--lbLine:#E5ECF4;
      --lbFont:Inter,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
#main-wrapper{font-family:var(--lbFont)}
.lb-btn{display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 14px;border-radius:10px;
  border:1px solid rgba(0,96,170,.25);background:#fff;color:var(--lbB);font:700 12.5px var(--lbFont);
  cursor:pointer;text-decoration:none;transition:.15s}
.lb-btn:hover{background:#F2F8FF;text-decoration:none;color:var(--lbB)}
.lb-btn-gold{background:var(--lbG);border-color:var(--lbG);color:#12203A}
.lb-btn-gold:hover{background:#FFD833;color:#12203A}
.lb-chips{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 14px}
.lb-chip{border:1px solid var(--lbLine);background:#fff;color:var(--lbMut);border-radius:999px;
  padding:7px 14px;font:600 12.5px var(--lbFont);cursor:pointer;transition:.15s}
.lb-chip b{color:var(--lbInk);margin-left:4px}
.lb-chip:hover{border-color:rgba(0,96,170,.4)}
.lb-chip.is-on{background:var(--lbB);border-color:var(--lbB);color:#fff}
.lb-chip.is-on b{color:var(--lbG)}
.lb-card{border:1px solid var(--lbLine);border-radius:16px;overflow:hidden;box-shadow:0 6px 24px -12px rgba(13,36,69,.12)}
.lb-toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:14px 16px;border-bottom:1px solid var(--lbLine);background:#FBFDFF}
.lb-search{position:relative;flex:1;min-width:210px}
.lb-search span{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;opacity:.55}
.lb-search input{width:100%;height:38px;padding:0 12px 0 34px;border:1px solid var(--lbLine);border-radius:10px;font:500 13.5px var(--lbFont);outline:none;transition:.15s}
.lb-search input:focus{border-color:var(--lbB);box-shadow:0 0 0 3px rgba(0,96,170,.12)}
.lb-select{height:38px;border:1px solid var(--lbLine);border-radius:10px;background:#fff;font:600 12.5px var(--lbFont);color:var(--lbInk);padding:0 10px}
.lb-info{margin-left:auto;font:600 12px var(--lbFont);color:var(--lbMut);white-space:nowrap}
.lb-tablewrap{position:relative;overflow-x:auto;-webkit-overflow-scrolling:touch}
.lb-table{border-collapse:collapse;font-family:var(--lbFont)}
.lb-table thead th{font:700 10.5px var(--lbFont);letter-spacing:.1em;text-transform:uppercase;color:#7C8DA6;background:#F6FAFF;border-bottom:1px solid var(--lbLine);padding:11px 14px;text-align:left;white-space:nowrap}
.lb-table tbody td{padding:12px 14px;border-bottom:1px solid #EFF4FA;vertical-align:top;font-size:13px;color:#33475F}
.lb-table tbody tr.lb-row:hover{background:#F8FBFF}
.lb-th-exp{width:36px}.lb-th-act{width:104px}
.lb-exp{width:26px;height:26px;border:1px solid var(--lbLine);border-radius:8px;background:#fff;cursor:pointer;font-size:11px;color:var(--lbB);transition:.15s;line-height:1}
.lb-exp:hover{border-color:var(--lbB)}
tr.lb-open .lb-exp{transform:rotate(90deg);background:var(--lbB);color:#fff;border-color:var(--lbB)}
.lb-name{font-weight:700;color:var(--lbInk)}
.lb-sub{font-size:11.5px;color:var(--lbMut);margin-top:2px}
.lb-tel{color:var(--lbB);text-decoration:none;font-weight:600}
.lb-wa{display:inline-block;margin-left:6px;color:#1FAF38;font-weight:800;text-decoration:none;font-size:12px}
.lb-badge{display:inline-block;padding:4px 10px;border-radius:999px;font:700 11px var(--lbFont);white-space:nowrap}
.ob-new{background:#E8F1FB;color:#0B63CE}.ob-packing{background:#FFF4D6;color:#9A6B00}
.ob-packed{background:#EDE9FE;color:#6D28D9}.ob-dispatched{background:#E7F6EC;color:#15803D}
.ob-cancelled{background:#FBE9E9;color:#C0272D}
.lb-idchip{display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;background:#EEF4FB;color:#39557C;font:700 10.5px var(--lbFont)}
.lb-acts{display:flex;gap:6px;align-items:center}
.lb-act{width:30px;height:30px;border:1px solid var(--lbLine);border-radius:9px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:13px;text-decoration:none;transition:.15s}
.lb-act:hover{border-color:var(--lbB);background:#F2F8FF;text-decoration:none}
.lb-detail{background:#F8FBFF!important}
.lb-detail>td{padding:14px 16px 16px 50px!important}
.lb-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:10px 22px}
.lb-grid dt{font:700 10px var(--lbFont);letter-spacing:.1em;text-transform:uppercase;color:#8CA0B8;margin:0 0 2px}
.lb-grid dd{margin:0;font-size:12.5px;color:#33475F;word-break:break-word}
.lb-loading{position:absolute;inset:0;display:none;align-items:center;justify-content:center;gap:10px;background:rgba(255,255,255,.72);font:700 13px var(--lbFont);color:var(--lbB);z-index:20}
.lb-loading.is-on{display:flex}
.lb-spin{width:18px;height:18px;border-radius:50%;border:3px solid rgba(0,96,170,.2);border-top-color:var(--lbB);animation:lbspin .7s linear infinite}
@keyframes lbspin{to{transform:rotate(360deg)}}
.dataTables_paginate{padding:12px 16px;text-align:right;font-family:var(--lbFont)}
.dataTables_paginate .paginate_button{display:inline-block;margin-left:4px;padding:6px 11px;border-radius:9px;border:1px solid var(--lbLine)!important;background:#fff!important;color:var(--lbInk)!important;font:600 12px var(--lbFont);cursor:pointer;text-decoration:none!important}
.dataTables_paginate .paginate_button.current{background:var(--lbB)!important;border-color:var(--lbB)!important;color:#fff!important}
.dataTables_paginate .paginate_button.disabled{opacity:.45;cursor:default}
.dataTables_info,.dataTables_length,.dataTables_filter{display:none}
.lb-empty{padding:44px 16px;text-align:center;color:var(--lbMut);font:600 13.5px var(--lbFont)}
.bulk-chip{border:1px solid var(--lbLine);background:#fff;color:var(--lbB);font:600 12px var(--lbFont);padding:5px 11px;border-radius:999px;cursor:pointer}
@media(max-width:768px){.lb-hide-sm{display:none!important}.lb-detail>td{padding-left:16px!important}.lb-info{display:none}}
</style>

<script src="<?= base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>assets/plugins/jquery-ui/jquery-ui.js"></script>
<script src="<?= base_url() ?>assets/plugins/popper/popper.js"></script>
<script src="<?= base_url() ?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="<?= base_url() ?>assets/js/app.js"></script>
<script src="<?= base_url() ?>assets/js/custom.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>

<script>
(function () {
  'use strict';
  var BASE = <?= json_encode(rtrim(base_url(), '/') . '/') ?>;
  var AJAX = BASE + <?= json_encode($cfg['ajax']) ?>;
  var EXPORT = BASE + <?= json_encode($cfg['export']) ?>;
  var RANGE = <?= json_encode((bool) $cfg['range']) ?>;
  var state = { q:'', status:'', order_by:'trans_id', order_dir:'desc', len:25,
                sdate: RANGE ? document.getElementById('lbFrom').value : '',
                edate: RANGE ? document.getElementById('lbTo').value : '' };
  var TEST = window.__HJ_TEST_ORDERS__ || null;
  var ordersErr = null;

  function waDigits(p){var d=String(p||'').replace(/\D/g,'');if(d.length===10)d='91'+d;return d.length>=11?d:'';}
  function badge(r){
    var m={new:'New',packing:'Packing',packed:'Packed',dispatched:'Dispatched',cancelled:'Cancelled'};
    return '<span class="lb-badge ob-'+r.st+'">'+m[r.st]+'</span>';
  }
  function cOrder(r){
    var wa=waDigits(r.mobile);
    return '<div class="lb-name">#'+r.id+(r.bill?'<span class="lb-idchip">Bill '+r.bill+'</span>':'')+'</div>'
      +'<div class="lb-sub" style="font-weight:600;color:var(--lbInk)">'+(r.consignee||'&mdash;')+'</div>'
      +(r.mobile?'<div class="lb-sub"><a class="lb-tel" href="tel:'+r.mobile+'">'+r.mobile+'</a>'
        +(wa?'<a class="lb-wa" target="_blank" rel="noopener" href="https://wa.me/'+wa+'">WA</a>':'')+'</div>':'');
  }
  function cDates(r){
    return '<div style="font-weight:600;color:var(--lbInk)">'+(r.date||'&mdash;')+'</div>'
      +'<div class="lb-sub">Dispatched: '+(r.disp||'&mdash;')+'</div>';
  }
  function cStatus(r){
    return badge(r)+(r.sp?'<div class="lb-sub">Install: '+r.sp+'</div>':'');
  }
  function cSource(r){
    return '<div style="font-weight:600;color:var(--lbInk)">'+(r.source||'&mdash;')+'</div>'
      +(r.lead?'<div class="lb-sub">Lead #'+r.lead+'</div>':'');
  }
  function cActions(r){
    return '<div class="lb-acts">'
      +'<a class="lb-act" title="View order" href="'+BASE+'cre/view_my_trasnport/'+r.id+'">&#128065;</a>'
      +'<a class="lb-act" title="Edit order" href="'+BASE+'cre/edit_transport/'+r.id+'">&#9998;</a></div>';
  }
  function detail(r){
    function dd(t,v){return '<div><dt>'+t+'</dt><dd>'+(v||'&mdash;')+'</dd></div>';}
    return '<dl class="lb-grid">'+dd('Address',(r.address||'')+(r.pincode?' &ndash; '+r.pincode:''))
      +dd('State',r.state)+dd('Service Provider',r.sp+(r.sp_pin?' ('+r.sp_pin+')':''))
      +dd('Dealer / Distributor',r.dealer)+dd('Sales Remark',r.remark)
      +dd('DC Printed',r.dc)+dd('Picklist',r.pick)
      +dd('Lead',r.lead?('<a href="'+BASE+'cre/lead_status/'+r.lead+'">#'+r.lead+'</a>'):'')
      +'</dl>';
  }

  var cols=[
    {data:null,orderable:false,render:function(){return '<button type="button" class="lb-exp">&#9656;</button>';}},
    {data:null,render:cOrder},
    {data:null,render:cDates,className:'lb-hide-sm'},
    {data:null,render:cStatus},
    {data:null,render:cSource,className:'lb-hide-sm'},
    {data:null,orderable:false,render:cActions}
  ];
  var common={columns:cols,searching:false,ordering:false,lengthChange:false,info:false,
    pageLength:state.len,autoWidth:false,dom:'rtp',
    createdRow:function(row){row.className+=' lb-row';},
    language:{emptyTable:'<div class="lb-empty">No orders found for this filter.</div>',
              zeroRecords:'<div class="lb-empty">No orders found for this filter.</div>'}};
  var dt;
  if (TEST){ common.data=filterTest(); dt=$('#ordersTable').DataTable(common); }
  else {
    common.serverSide=true;
    common.ajax={url:AJAX,type:'GET',
      data:function(d){return {draw:d.draw,start:d.start,length:d.length,q:state.q,status:state.status,
        sdate:state.sdate,edate:state.edate,order_by:state.order_by,order_dir:state.order_dir};},
      dataSrc:function(json){ if(json && json.error){ ordersErr=json.error; } return json.data||[]; },
      error:function(xhr){
        $('#lbLoading').removeClass('is-on');
        function show(m){$('#ordersTable tbody').html('<tr><td colspan="6" class="lb-empty">'+m+
          ' <button type="button" class="bulk-chip" onclick="location.reload()">Retry</button></td></tr>');}
        if(ordersErr){show('The query failed \u2014 '+String(ordersErr).replace(/[<>]/g,'')+'. Check the SQL log, then');return;}
        $.getJSON(BASE+'cre/leads_ping').done(function(p){
          if(!p||!p.engine){show('Backend endpoints missing \u2014 deploy the updated <b>Cre.php</b>, <b>Cre_leads_model.php</b> and <b>Cre_orders_model.php</b>.');}
          else if(!p.orders){show('Orders backend missing \u2014 deploy <b>Cre_orders_model.php</b> and the updated <b>Cre.php</b> (leads work, orders endpoint absent).');}
          else if(xhr&&xhr.status===404){show('Orders endpoint not found \u2014 redeploy <b>Cre.php</b> + <b>Cre_orders_model.php</b>.');}
          else{show('Could not load orders (server said '+(xhr?xhr.status:'?')+'). Check the PHP/SQL log, then');}
        }).fail(function(){show('Backend endpoints missing \u2014 deploy the updated <b>Cre.php</b>, <b>Cre_leads_model.php</b> and <b>Cre_orders_model.php</b>.');});
      }};
    dt=$('#ordersTable').DataTable(common);
    dt.on('processing.dt',function(e,s,busy){$('#lbLoading').toggleClass('is-on',!!busy);});
  }
  function filterTest(){
    var a=(TEST||[]).slice();
    if(state.status)a=a.filter(function(r){return r.st===state.status;});
    if(state.q){var q=state.q.toLowerCase();
      a=a.filter(function(r){return (r.id+' '+r.consignee+' '+r.mobile+' '+(r.state||'')).toLowerCase().indexOf(q)>-1;});}
    var asc=state.order_dir==='asc'?1:-1,k=state.order_by;
    a.sort(function(x,y){var vx=k==='t_date'?x.date:x.id,vy=k==='t_date'?y.date:y.id;
      return (vx>vy?1:vx<vy?-1:0)*asc;});
    return a;
  }
  function reload(){ if(TEST){dt.clear().rows.add(filterTest()).draw();} else dt.ajax.reload(); }

  var tmr;
  $('#lbSearch').on('input',function(){clearTimeout(tmr);var v=this.value;
    tmr=setTimeout(function(){state.q=$.trim(v);reload();},350);});
  $('#lbSort').on('change',function(){var p=this.value.split(':');state.order_by=p[0];state.order_dir=p[1];reload();});
  $('#lbLen').on('change',function(){state.len=+this.value;dt.page.len(state.len);reload();});
  $('#lbRefresh').on('click',reload);
  $('#lbChips').on('click','.lb-chip',function(){
    $('#lbChips .lb-chip').removeClass('is-on');$(this).addClass('is-on');
    state.status=this.getAttribute('data-status')||'';reload();});
  if (RANGE){
    $('#lbApply').on('click',function(){
      state.sdate=$('#lbFrom').val();state.edate=$('#lbTo').val();reload();});
  }
  $('#lbExport').on('click',function(e){
    this.href=EXPORT+'?q='+encodeURIComponent(state.q)+'&status='+encodeURIComponent(state.status)
      +'&sdate='+encodeURIComponent(state.sdate)+'&edate='+encodeURIComponent(state.edate)
      +'&order_by='+state.order_by+'&order_dir='+state.order_dir;
    if(TEST)e.preventDefault();});
  function updateInfo(){var i=dt.page.info();
    $('#lbInfo').text(i.recordsDisplay?'Showing '+(i.start+1)+'\u2013'+i.end+' of '+i.recordsDisplay:'');}
  dt.on('draw',updateInfo);updateInfo();

  $('#ordersTable tbody').on('click','.lb-exp',function(){
    var tr=$(this).closest('tr'),row=dt.row(tr);
    if(row.child.isShown()){row.child.hide();tr.removeClass('lb-open');}
    else{row.child(detail(row.data()),'lb-detail').show();tr.addClass('lb-open');}
  });
})();
</script>
</body>
</html>
