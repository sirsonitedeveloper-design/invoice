<!-- BUTTON -->

<!-- MODAL -->
<div id="expenseModal" class="modal">
  <div class="modal-content">

    <!-- HEADER -->
    <div class="modal-header">
 <h2>  + Add Purity</h2>
       <span class="close" onclick="closeModal()">&times;</span>
    </div>

    <!-- FORM -->
    <form class="modal-form">
        <label>Purity Type <span>*</span></label>
      <select>
        <option>Select Type</option>
        <option>Karat</option>
        <option>Percentage</option>
      </select>

      <label>Purity Value <span>*</span></label>
      <input type="text" placeholder="Enter purity value (e.g. 22 or 99.9)">

      <!-- FOOTER -->
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeModal('purityModal')">
          Cancel
        </button>
        <button type="submit" class="btn-save">
          Add Purity
        </button>
      </div>

    </form>

  </div>
</div>