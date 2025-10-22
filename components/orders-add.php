<div id="orderModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeOrderModal()">&times;</span>
    <h2>Create Order</h2>
    <form id="orderForm">
      <div class="form-group">
        <label>Order Name*</label>
        <input type="text" name="order_name" required />
      </div>
      <div class="form-group">
        <label>Stage</label>
        <input type="text" name="stage" />
      </div>
      <div class="form-group">
        <label>Contact</label>
        <input type="text" name="contact" />
      </div>
      <div class="form-group">
        <label>Store</label>
        <input type="text" name="store" />
      </div>
      <div class="form-group">
        <label>Total Price</label>
        <input type="text" name="total_price" />
      </div>
      <div class="form-group">
        <label>Created Date</label>
        <input type="date" name="created_date" />
      </div>
      <div class="form-group">
        <label>Line Items</label>
        <input type="text" name="line_items" />
      </div>
      <div class="form-group">
        <button class="btn add-btn" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>
