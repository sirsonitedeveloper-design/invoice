<!-- BUTTON -->

<!-- MODAL -->
<div id="expenseModal" class="modal">
  <div class="modal-content">

    <!-- HEADER -->
    <div class="modal-header">
 <h2>   Add Stone</h2>
       <span class="close" onclick="closeModal()">&times;</span>
    </div>

    <!-- FORM -->
    <form class="modal-form">
      <label>Name <span>*</span></label>
      <input type="text" placeholder="Enter stone name">

      <label>Short Code</label>
      <input type="text" placeholder="Enter short code">

      <!-- FOOTER -->
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeModal('stoneModal')">
          Cancel
        </button>
        <button type="submit" class="btn-save">
          Add Stone
        </button>
      </div>

    </form>

  </div>
</div>