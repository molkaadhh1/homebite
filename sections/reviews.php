<?php
   $user_name = '';
   if(!empty($user_id)){
      $select_user = $conn->prepare("SELECT name FROM `user` WHERE id = ?");
      $select_user->execute([$user_id]);
      if($select_user->rowCount() > 0){
         $fetch_user = $select_user->fetch(PDO::FETCH_ASSOC);
         $user_name = $fetch_user['name'];
      }
   }

   // Fetch all approved reviews
   $reviews = [];
   $select_reviews = $conn->prepare("SELECT * FROM `reviews` WHERE status = 'approved' ORDER BY id DESC LIMIT 10");
   $select_reviews->execute();
   if($select_reviews->rowCount() > 0){
      while($fetch_reviews = $select_reviews->fetch(PDO::FETCH_ASSOC)){
         $reviews[] = $fetch_reviews;
      }
   }
   $reviews_count = count($reviews);
?>
<section class="reviews" id="reviews">
   <h1 class="heading">Customer Reviews</h1>
   
   <!-- Display Approved Reviews -->
   <?php if($reviews_count > 0): ?>
      <div class="reviews-slider-container" id="reviews-slider">
         <?php if ($reviews_count > 3): ?>
            <button class="slider-btn prev" onclick="moveReviewsSlider(-1)"><i class="fas fa-angle-left"></i></button>
            <button class="slider-btn next" onclick="moveReviewsSlider(1)"><i class="fas fa-angle-right"></i></button>
         <?php endif; ?>
         
         <div class="slider-wrapper">
            <div class="slider-track <?= $reviews_count > 3 ? '' : 'no-slider' ?>" id="reviews-track">
               <?php foreach ($reviews as $fetch_reviews): ?>
                  <div class="box-wrapper">
                     <div class="box">
                        <div class="stars">
                           <?php for($i = 1; $i <= 5; $i++): ?>
                               <?php if($i <= $fetch_reviews['rating']): ?>
                                   <i class="fas fa-star"></i>
                               <?php else: ?>
                                   <i class="far fa-star"></i>
                               <?php endif; ?>
                           <?php endfor; ?>
                        </div>
                        <p>"<?= htmlspecialchars($fetch_reviews['comment']) ?>"</p>
                        <h3>- <?= htmlspecialchars($fetch_reviews['name']) ?></h3>
                     </div>
                  </div>
               <?php endforeach; ?>
            </div>
         </div>
      </div>
   <?php else: ?>
      <p class="empty" style="font-size: 1.5rem; color: var(--black); text-align: center; margin-bottom: 3rem;">No reviews yet! Be the first to leave one.</p>
   <?php endif; ?>

   <!-- Leave a Review Form -->
   <div class="add-review">
      <h3>Leave a Review</h3>
      <form action="" method="post">
         <?php if(empty($user_id)): ?>
            <input type="text" name="reviewer_name" required placeholder="Your Name" class="box" maxlength="50">
         <?php else: ?>
            <div class="user-info-msg">
               <i class="fas fa-user-circle"></i>
               <span>Posting review as <strong><?= htmlspecialchars($user_name); ?></strong></span>
            </div>
         <?php endif; ?>
         
         <div class="star-rating-container">
            <span class="rating-label">Rating:</span>
            <div class="star-input-group">
               <input type="radio" id="star5" name="rating" value="5" required />
               <label for="star5" title="5 stars"><i class="fas fa-star"></i></label>
               
               <input type="radio" id="star4" name="rating" value="4" />
               <label for="star4" title="4 stars"><i class="fas fa-star"></i></label>
               
               <input type="radio" id="star3" name="rating" value="3" />
               <label for="star3" title="3 stars"><i class="fas fa-star"></i></label>
               
               <input type="radio" id="star2" name="rating" value="2" />
               <label for="star2" title="2 stars"><i class="fas fa-star"></i></label>
               
               <input type="radio" id="star1" name="rating" value="1" />
               <label for="star1" title="1 star"><i class="fas fa-star"></i></label>
            </div>
         </div>
         
         <textarea name="comment" required placeholder="Your Review..." cols="30" rows="5" maxlength="500"></textarea>
         
         <input type="submit" value="Submit Review" name="submit_review" class="btn">
      </form>
   </div>
</section>

<script>
let reviewsIndex = 0;
let reviewsInterval = null;

function moveReviewsSlider(direction) {
   const track = document.getElementById('reviews-track');
   if (!track) return;
   const cards = track.querySelectorAll('.box-wrapper');
   const totalItems = cards.length;
   if (totalItems === 0) return;
   
   let visibleItems = 3;
   if (window.innerWidth <= 768) {
      visibleItems = 1;
   } else if (window.innerWidth <= 991) {
      visibleItems = 2;
   }
   
   const maxIndex = Math.max(0, totalItems - visibleItems);
   
   // Adjust index with infinite looping
   reviewsIndex += direction;
   if (reviewsIndex < 0) {
      reviewsIndex = maxIndex;
   } else if (reviewsIndex > maxIndex) {
      reviewsIndex = 0;
   }
   
   const firstCard = cards[0];
   if (!firstCard) return;
   
   const cardWidth = firstCard.getBoundingClientRect().width;
   const gap = 20; // 2rem gap = 20px
   const translateOffset = -reviewsIndex * (cardWidth + gap);
   
   track.style.transform = `translateX(${translateOffset}px)`;
   
   resetReviewsTimer();
}

function startReviewsTimer() {
   const track = document.getElementById('reviews-track');
   if (!track) return;
   const cards = track.querySelectorAll('.box-wrapper');
   let visibleItems = 3;
   if (window.innerWidth <= 768) {
      visibleItems = 1;
   } else if (window.innerWidth <= 991) {
      visibleItems = 2;
   }
   
   if (cards.length <= visibleItems) return; // Don't autoplay if all items are visible
   
   reviewsInterval = setInterval(() => {
      moveReviewsSlider(1);
   }, 4000); // Automatically slide every 4 seconds
}

function stopReviewsTimer() {
   if (reviewsInterval) {
      clearInterval(reviewsInterval);
      reviewsInterval = null;
   }
}

function resetReviewsTimer() {
   stopReviewsTimer();
   startReviewsTimer();
}

// Event Listeners for Autoplay Control
document.addEventListener('DOMContentLoaded', () => {
   const sliderContainer = document.getElementById('reviews-slider');
   if (sliderContainer) {
      sliderContainer.addEventListener('mouseenter', stopReviewsTimer);
      sliderContainer.addEventListener('mouseleave', startReviewsTimer);
   }
   
   const track = document.getElementById('reviews-track');
   if (track) {
      reviewsIndex = 0;
      moveReviewsSlider(0);
      startReviewsTimer();
   }
});

// Update slider positions on window resize
window.addEventListener('resize', () => {
   const track = document.getElementById('reviews-track');
   if (track) {
      moveReviewsSlider(0);
   }
});
</script>
