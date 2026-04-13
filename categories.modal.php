<!-- BUTTON TO OPEN MODAL -->


<?php include 'includes/header.php'; ?>

<!-- MODAL -->
<div id="expenseModal" class="modal">
  <div class="modal-content">

    <!-- HEADER -->
    <div class="modal-header">
      <h2> Add Category</h2>
      <span class="close" onclick="closeModal()">&times;</span>
    </div>

    <!-- FORM -->
    <form class="modal-form">

      <label>Name<span>*</label>
      <input type="text" value="name" placeholder="Enter Title">

       <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn-save">Add Category</button>
      </div>

    </form>

  </div>
</div>