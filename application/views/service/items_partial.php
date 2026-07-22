<?php foreach ($items as $item): ?>
    <div class="item">
        <h2><?php echo $item->bs_id; ?></h2>
        <p><?php echo $item->bs_barcode; ?></p>
    </div>
<?php endforeach; ?>
