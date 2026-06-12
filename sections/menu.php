<style>
.dish-modal {
   display: none; 
   position: fixed; 
   z-index: 1000; 
   left: 0;
   top: 0;
   width: 100%; 
   height: 100%; 
   overflow: auto; 
   background-color: rgba(0,0,0,0.6); 
}
.dish-modal-content {
   background-color: #fff;
   margin: 10% auto; 
   padding: 20px;
   border-radius: .5rem;
   width: 90%;
   max-width: 500px;
   position: relative;
   text-align: center;
}
.dish-modal-content img {
   max-width: 100%;
   border-radius: .5rem;
   margin-bottom: 15px;
}
.dish-modal-content h3 {
   font-size: 2.5rem;
   color: var(--black);
   margin-bottom: 10px;
}
.dish-modal-content p {
   font-size: 1.5rem;
   color: var(--light-color);
   margin-bottom: 10px;
   text-align: left;
}
.dish-modal-content .price {
   font-size: 2rem;
   color: var(--black);
   font-weight: bold;
   margin-bottom: 15px;
}
.dish-modal-close {
   position: absolute;
   top: 10px;
   right: 15px;
   color: #aaa;
   font-size: 28px;
   font-weight: bold;
   cursor: pointer;
}
.dish-modal-close:hover {
   color: var(--red);
}
</style>

<?php
   // Group menu items by category
   $entrees = [];
   $main_courses = [];
   $desserts = [];

   $select_products = $conn->prepare("SELECT * FROM `menu_items`");
   $select_products->execute();
   if($select_products->rowCount() > 0){
      while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
         if($fetch_products['category'] == 'entree'){
            $entrees[] = $fetch_products;
         } elseif($fetch_products['category'] == 'main_course'){
            $main_courses[] = $fetch_products;
         } elseif($fetch_products['category'] == 'dessert'){
            $desserts[] = $fetch_products;
         }
      }
   }

   function render_menu_category($category_id, $category_title, $items) {
      $item_count = count($items);
      if ($item_count == 0) {
         return; // Skip category if empty
      }
      
      $is_slider = $item_count > 3;
      $track_class = $is_slider ? '' : 'no-slider';
      ?>
      <div class="menu-category">
         <h2 class="category-title"><?= htmlspecialchars($category_title) ?></h2>
         
         <div class="slider-container" id="slider-<?= $category_id ?>">
            <?php if ($is_slider): ?>
               <button class="slider-btn prev" onclick="moveSlider('<?= $category_id ?>', -1)"><i class="fas fa-angle-left"></i></button>
               <button class="slider-btn next" onclick="moveSlider('<?= $category_id ?>', 1)"><i class="fas fa-angle-right"></i></button>
            <?php endif; ?>
            
            <div class="slider-wrapper">
               <div class="slider-track <?= $track_class ?>" id="track-<?= $category_id ?>">
                  <?php foreach ($items as $fetch_products): ?>
                     <div class="box-wrapper">
                        <div class="box" onclick="document.getElementById('modal-<?= $fetch_products['id'] ?>').style.display='block'" style="cursor:pointer;">
                           <div class="price"><?= number_format($fetch_products['price'], 0) ?> DNT</div>
                           <img src="uploaded_img/<?= $fetch_products['image'] ?>" alt="">
                           <div class="name"><?= $fetch_products['name'] ?></div>
                           <span class="btn">View Details</span>
                        </div>
                     </div>
                  <?php endforeach; ?>
               </div>
            </div>
         </div>
      </div>
      
      <!-- Modals (rendered outside slider track for overlay layout correctness) -->
      <?php foreach ($items as $fetch_products): ?>
         <div id="modal-<?= $fetch_products['id'] ?>" class="dish-modal">
            <div class="dish-modal-content">
               <span class="dish-modal-close" onclick="document.getElementById('modal-<?= $fetch_products['id'] ?>').style.display='none'">&times;</span>
               <img src="uploaded_img/<?= $fetch_products['image'] ?>" alt="<?= $fetch_products['name'] ?>">
               <h3><?= $fetch_products['name'] ?></h3>
               <p><strong>Description:</strong> <?= !empty($fetch_products['description']) ? nl2br(htmlspecialchars($fetch_products['description'])) : 'No description available.' ?></p>
               <p><strong>Ingredients:</strong> <?= !empty($fetch_products['ingredients']) ? nl2br(htmlspecialchars($fetch_products['ingredients'])) : 'No ingredients listed.' ?></p>
               <div class="price"><?= number_format($fetch_products['price'], 0) ?> DNT</div>
               
               <form action="" method="post">
                  <input type="hidden" name="pid" value="<?= $fetch_products['id'] ?>">
                  <input type="hidden" name="name" value="<?= $fetch_products['name'] ?>">
                  <input type="hidden" name="price" value="<?= $fetch_products['price'] ?>">
                  <input type="hidden" name="image" value="<?= $fetch_products['image'] ?>">
                  <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1" style="border: 1px solid var(--black); padding: 5px; font-size: 1.5rem; width: 60px; margin-right: 10px;">
                  <input type="submit" class="btn" name="add_to_cart" value="add to cart">
               </form>
            </div>
         </div>
      <?php endforeach; ?>
      <?php
   }
?>

<section id="menu" class="menu">
   <h1 class="heading">Today's menu</h1>
   
   <?php
      if (count($entrees) > 0 || count($main_courses) > 0 || count($desserts) > 0) {
         render_menu_category('entree', 'Entrées', $entrees);
         render_menu_category('main_course', 'Main Courses', $main_courses);
         render_menu_category('dessert', 'Desserts', $desserts);
      } else {
         echo '<p class="btn" style="max-width: 30rem; margin: 0 auto; display: block;">no products added yet!</p>';
      }
   ?>
</section>

<script>
// Slider logic
const sliderStates = {
   entree: 0,
   main_course: 0,
   dessert: 0
};

function moveSlider(category, direction) {
   const track = document.getElementById(`track-${category}`);
   if (!track) return;
   const cards = track.querySelectorAll('.box-wrapper');
   const totalItems = cards.length;
   if (totalItems === 0) return;
   
   // Determine visible items based on screen width
   let visibleItems = 3;
   if (window.innerWidth <= 768) {
      visibleItems = 1;
   } else if (window.innerWidth <= 991) {
      visibleItems = 2;
   }
   
   const maxIndex = Math.max(0, totalItems - visibleItems);
   
   // Update index
   sliderStates[category] += direction;
   if (sliderStates[category] < 0) {
      sliderStates[category] = 0;
   } else if (sliderStates[category] > maxIndex) {
      sliderStates[category] = maxIndex;
   }
   
   // Calculate translate offset dynamically based on card size
   const firstCard = cards[0];
   if (!firstCard) return;
   
   const cardWidth = firstCard.getBoundingClientRect().width;
   const gap = 20; // gap is 2rem (20px)
   const translateOffset = -sliderStates[category] * (cardWidth + gap);
   
   track.style.transform = `translateX(${translateOffset}px)`;
   
   // Update slider button disabled states
   const sliderContainer = document.getElementById(`slider-${category}`);
   if (sliderContainer) {
      const prevBtn = sliderContainer.querySelector('.slider-btn.prev');
      const nextBtn = sliderContainer.querySelector('.slider-btn.next');
      
      if (prevBtn) {
         if (sliderStates[category] === 0) {
            prevBtn.classList.add('disabled');
         } else {
            prevBtn.classList.remove('disabled');
         }
      }
      
      if (nextBtn) {
         if (sliderStates[category] === maxIndex) {
            nextBtn.classList.add('disabled');
         } else {
            nextBtn.classList.remove('disabled');
         }
      }
   }
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    if (event.target.classList.contains('dish-modal')) {
        event.target.style.display = "none";
    }
}

// Initialize slider positions and buttons
document.addEventListener('DOMContentLoaded', () => {
   ['entree', 'main_course', 'dessert'].forEach(cat => {
      const track = document.getElementById(`track-${cat}`);
      if (track) {
         sliderStates[cat] = 0;
         moveSlider(cat, 0);
      }
   });
});

// Update translation on window resize
window.addEventListener('resize', () => {
   ['entree', 'main_course', 'dessert'].forEach(cat => {
      const track = document.getElementById(`track-${cat}`);
      if (track) {
         moveSlider(cat, 0);
      }
   });
});
</script>
