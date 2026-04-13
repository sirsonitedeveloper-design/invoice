<!-- BUTTON TO OPEN MODAL -->


<?php include 'includes/header.php'; ?>

<!-- MODAL -->
<div id="expenseModal" class="modal">
  <div class="modal-content">

    <!-- HEADER -->
    <div class="modal-header">
      <h2>Add Expenses</h2>
      <span class="close" onclick="closeModal()">&times;</span>
    </div>

    <!-- FORM -->
    <form class="modal-form">

      <label>Expense Date <span>*</span></label>
      <input type="date" value="2026-09-04">

      <label>Amount <span>*</span></label>
      <input type="number" placeholder="0.00">

      <label>Expense Category <span>*</span></label>
      <select>
        <option>Select Category</option>
        <option>Travel</option>
        <option>Food</option>
      </select>

      <label class="span-modal">Payment Method <span >*</span></label>
      <select>
        <option>Select Payment Method</option>
        <option>Cash</option>
        <option>UPI</option>
      </select>

      <label>Description</label>
      <textarea placeholder="Enter description"></textarea>

      <!-- FOOTER -->
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn-save">Save Expense</button>
      </div>

    </form>

  </div>
</div>