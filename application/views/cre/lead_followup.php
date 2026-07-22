<!DOCTYPE html>
<html>
<head>
    <title>Lead Follow Ups</title>

    <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.css') ?>">
    <script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.min.js') ?>"></script>
</head>

<body>

<div class="container mt-4">
    <h3>Lead Follow Ups</h3>

    <table id="leadTable" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Lead ID</th>
                <th>Client Name</th>
                <th>Phone</th>
                <th>Created By</th>
                <th>Demo By</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
</div>

<!-- SINGLE MODAL -->
<div class="modal fade" id="completeModal">
  <div class="modal-dialog">
    <form id="completeForm" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5>Complete Action</h5>
        </div>
        <div class="modal-body">
          <input type="text" name="remark" class="form-control" placeholder="Enter Remark" required>
        </div>
        <div class="modal-footer">
          <button class="btn btn-success">Submit</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$(document).ready(function () {

    let table = $('#leadTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "<?= base_url('cre/get_followups') ?>",
            type: "POST"
        },
        pageLength: 25,
        columns: [
            { data: "lead_id" },
            { data: "own_name" },
            { data: "own_phone" },
            { data: "created_by" },
            { data: "demo_by" },
            { data: "status" },
            { data: "date" },
            { data: "action", orderable: false }
        ]
    });

    // OPEN MODAL
    $(document).on('click', '.completeBtn', function () {
        let id = $(this).data('id');
        $('#completeForm').attr('action', "<?= base_url('cre/complete_lead_action_demo/') ?>" + id);
        $('#completeModal').modal('show');
    });

});
</script>

</body>
</html>