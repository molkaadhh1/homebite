<section class="order" id="order" >
   <h1 class="heading">order now</h1>
   <form action="" method="post">
      <div class="display-orders">
         <?php
            $total_products = '';
            if($user_id != ''){
               if($select_cart->rowCount() > 0){
                  while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                     $cart_item[] = $fetch_cart['name'].' ( '.$fetch_cart['price'].' x '.$fetch_cart['quantity'].' ) - ';
                     echo '<p>'.$fetch_cart['name'].' <span>('.$fetch_cart['price'].' x '.$fetch_cart['quantity'].')</span></p>';
                  }
                  if(isset($cart_item)){
                     $total_products = implode($cart_item);
                  }
               }else{
                  echo '<p class="empty"><span>your cart is empty!</span></p>';
               }
            } else {
               echo '<p class="empty"><span>please login to order!</span></p>';
            }
         ?>
      </div>
      <input type="hidden" name="total_products" value="<?= htmlspecialchars($total_products); ?>">
      <input type="hidden" name="total_price" value="<?= $grand_total ?? 0; ?>">

      <div class="flex">
         <div class="inputBox">
            <span>your name :</span>
            <input type="text" name="name" class="box" required placeholder="enter your name" maxlength="20">
         </div>
         <div class="inputBox">
            <span>your number :</span>
            <input type="number" name="number" class="box" required placeholder="enter your number" min="0" max="9999999999" onkeypress="if(this.value.length == 10) return false;">
         </div>
         <div class="inputBox">
            <span>payment method</span>
            <select name="method" class="box">
               <option value="cash on delivery">cash on delivery</option>
               <option value="credit card">credit card</option>
            </select>
         </div>
         <div class="inputBox">
            <span>type your adresse  :</span>
            <input type="text" name="flat" class="box" required placeholder="e.g. flat no." maxlength="50">
         </div>
         <div class="inputBox">
            <span>type your your house number :</span>
            <input type="text" name="street" class="box" required placeholder="e.g. street name." maxlength="50">
         </div>
      </div>

      <?php if(isset($grand_total) && $grand_total > 0): ?>
         <button type="submit" name="order" class="btn">order now</button>
      <?php endif; ?>
   </form>
</section>
