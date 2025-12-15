<!-- Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="background: linear-gradient(135deg, #1a1a2e, #222831); border: 1px solid rgba(255,190,51,0.2); border-radius: 20px;">
      <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px 25px;">
        <h5 class="modal-title" style="color: #fff; font-weight: 600;">
          <i class="fa fa-shopping-cart mr-2" style="color: #ffbe33;"></i>Your Cart
          <span id="cartItemCount" class="badge" style="background: #ffbe33; color: #222; margin-left: 10px;">0</span>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 1;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="padding: 25px; max-height: 400px; overflow-y: auto;">
        <div id="cartLoading" class="text-center py-4">
          <i class="fa fa-spinner fa-spin" style="font-size: 30px; color: #ffbe33;"></i>
          <p style="color: #888; margin-top: 10px;">Loading cart...</p>
        </div>
        <div id="cartItems" style="display: none;">
          <!-- Cart items will be loaded here -->
        </div>
        <div id="emptyCart" class="text-center py-5" style="display: none;">
          <i class="fa fa-shopping-cart" style="font-size: 50px; color: #444; margin-bottom: 15px;"></i>
          <p style="color: #888;">Your cart is empty</p>
          <a href="{{ route('menu') }}" class="btn" style="background: linear-gradient(135deg, #ffbe33, #ff9500); color: #222; border-radius: 10px; padding: 10px 25px; font-weight: 600;">
            Browse Menu
          </a>
        </div>
      </div>
      <div class="modal-footer" id="cartFooter" style="border-top: 1px solid rgba(255,255,255,0.1); padding: 20px 25px; display: none;">
        <div class="d-flex justify-content-between align-items-center w-100">
          <div>
            <span style="color: #888;">Total:</span>
            <span id="cartTotal" style="color: #ffbe33; font-size: 24px; font-weight: 700; margin-left: 10px;">₹0</span>
          </div>
          <div>
            <button type="button" class="btn mr-2" onclick="clearCart()" style="background: transparent; border: 1px solid #dc3545; color: #dc3545; border-radius: 10px; padding: 10px 20px;">
              Clear Cart
            </button>
            <a href="javascript:void(0)" onclick="proceedToCheckout()" class="btn" style="background: linear-gradient(135deg, #ffbe33, #ff9500); color: #222; border-radius: 10px; padding: 10px 25px; font-weight: 600;">
              Checkout <i class="fa fa-arrow-right ml-2"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.cart-item {
  background: rgba(255,255,255,0.03);
  border-radius: 12px;
  padding: 15px;
  margin-bottom: 15px;
  display: flex;
  align-items: center;
  gap: 15px;
}
.cart-item img {
  width: 70px;
  height: 70px;
  object-fit: cover;
  border-radius: 10px;
}
.cart-item-placeholder {
  width: 70px;
  height: 70px;
  background: linear-gradient(135deg, #ffbe33, #ff9500);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.cart-item-details {
  flex: 1;
}
.cart-item-name {
  color: #fff;
  font-weight: 600;
  margin-bottom: 5px;
}
.cart-item-price {
  color: #ffbe33;
  font-weight: 600;
}
.cart-qty-controls {
  display: flex;
  align-items: center;
  gap: 10px;
}
.cart-qty-btn {
  width: 30px;
  height: 30px;
  border-radius: 8px;
  border: none;
  background: rgba(255,190,51,0.2);
  color: #ffbe33;
  cursor: pointer;
  font-weight: 600;
}
.cart-qty-btn:hover {
  background: #ffbe33;
  color: #222;
}
.cart-qty {
  color: #fff;
  font-weight: 600;
  min-width: 30px;
  text-align: center;
}
.cart-remove {
  background: transparent;
  border: none;
  color: #dc3545;
  cursor: pointer;
  padding: 5px;
}
</style>
