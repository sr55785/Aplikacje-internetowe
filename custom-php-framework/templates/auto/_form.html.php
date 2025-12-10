<?php
    /** @var $item ?\App\Model\Samochody */
?>

<div class="form-group">
    <label for="Marka">Marka</label>
    <input type="text" id="Marka" name="samochody[Marka]" value="<?= $item ? $item->getMarka() : '' ?>">
</div>

<div class="form-group">
    <label for="Model">Model</label>
    <input type="text" id="Model" name="samochody[Model]" value="<?= $item ? $item->getModel() : '' ?>">
</div>

<div class="form-group">
    <label></label>
    <input type="submit" value="Submit">
</div>
