<!DOCTYPE html>
<html>
<head>
    <title>Infinite Scroll Example</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div id="itemsContainer">
        <!-- Initial data will be loaded here -->
    </div>

    <script type="text/javascript">
        var offset = 0;
        var limit = 10;
        var loading = false;

        function loadItems() {
            if (loading) return;
            loading = true;
            $.ajax({
                url: "<?php echo base_url('service/get_items'); ?>/" + offset + "/" + limit,
                method: "GET",
                dataType: "html",
                success: function (data) {
                    if (data.trim() != "") {
                        $("#itemsContainer").append(data);
                        offset += limit;
                        loading = false;
                    }
                }
            });
        }

        $(document).ready(function () {
            loadItems();

            $(window).scroll(function () {
                if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
                    loadItems();
                }
            });
        });
    </script>
</body>
</html>
