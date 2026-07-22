<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Database Name</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <h2>Change Database Name</h2>

    <label for="database_name">Enter New Database Name:</label>
    <input type="text" id="database_name" placeholder="Enter DB Name" value="u659646435_himajalnew">
    <button id="change_db">Change Database</button>

    <p id="status"></p>
    <p>Change to restore - u659646435_himajaltest</p>
    <script>
        $(document).ready(function(){
            $("#change_db").click(function(){
                var dbName = $("#database_name").val();

                if(dbName !== '') {
                    $.ajax({
                        url: "<?= base_url('DatabaseController/change_database') ?>",
                        type: "POST",
                        data: { database_name: dbName },
                        dataType: "json",
                        success: function(response) {
                            $("#status").text(response.message);
                            if (response.status === 'success') {
                                setTimeout(() => location.reload(), 1500);
                            }
                        }
                    });
                } else {
                    $("#status").text("Please enter a database name.");
                }
            });
        });
    </script>

</body>
</html>
