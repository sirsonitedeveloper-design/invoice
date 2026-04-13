<!-- BUTTON TO OPEN MODAL -->


<?php include 'includes/header.php'; ?>

<!-- MODAL -->
<div id="expenseModal" class="modal">
  <div class="modal-content">

    <!-- HEADER -->
    <div class="modal-header">
      <h2>Add Chalnis</h2>
      <span class="close" onclick="closeModal()">&times;</span>
    </div>

    <!-- FORM -->
    <form class="modal-form">

     
      <label>Name <span>*</span></label>
      <input type="text">

      <label>Short Code</label>
      <input type="text" >

      <!-- FOOTER -->
      <div class="modal-footer">
        
        <button type="submit" class="btn-save">
        submit
        </button>
      </div>

    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>