<!-- BUTTON -->

<!-- MODAL -->
<div id="expenseModal" class="modal">
  <div class="modal-content">

    <!-- HEADER -->
    <div class="modal-header">
 <h2>Add SubCategory</h2>
       <span class="close" onclick="closeModal()">&times;</span>
    </div>

    <!-- FORM -->
    <form class="modal-form">
 <label>Subcategory Name <span>*</span></label>
      <input type="text" placeholder="Enter Subcategory Name">
   <label>Parent Category <span>*</span></label>
      <select>
        <option>Select Category</option>
        <option>Gold</option>
        <option>Silver</option>
      </select>

    
      <!-- FOOTER -->
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn-save">Save SubCategory</button>
      </div>

    </form>

  </div>
</div>