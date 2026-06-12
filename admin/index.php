<?php
include '../config.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: signin.php');
    exit;
}

$admin_id = $_SESSION['admin_id'];

if(isset($_POST['add_product'])){
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
   $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
   $ingredients = filter_var($_POST['ingredients'], FILTER_SANITIZE_STRING);

   $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = '../uploaded_img/'.$image;
   $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);

   $select_product = $conn->prepare("SELECT * FROM `menu_items` WHERE name = ?");
   $select_product->execute([$name]);

   if($select_product->rowCount() > 0){
      $message[] = 'product name already exist!';
   }else{
      if($image_size > 2000000){
         $message[] = 'image size is too large!';
      }else{
         $insert_product = $conn->prepare("INSERT INTO menu_items (category, name, price, description, ingredients, image) VALUES (?, ?, ?, ?, ?, ?)");
         $insert_product->execute([$category, $name, $price, $description, $ingredients, $image]);

         move_uploaded_file($image_tmp_name, $image_folder);
         $message[] = 'new dish added!';
      }
   }
}

if(isset($_POST['update_product'])){
   $update_id = $_POST['update_id'];
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
   $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
   $ingredients = filter_var($_POST['ingredients'], FILTER_SANITIZE_STRING);
   $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);

   $update_query = $conn->prepare("UPDATE `menu_items` SET category = ?, name = ?, price = ?, description = ?, ingredients = ? WHERE id = ?");
   $update_query->execute([$category, $name, $price, $description, $ingredients, $update_id]);

   $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
   if(!empty($image)){
      $image_size = $_FILES['image']['size'];
      $image_tmp_name = $_FILES['image']['tmp_name'];
      $image_folder = '../uploaded_img/'.$image;

      if($image_size > 2000000){
         $message[] = 'image size is too large!';
      }else{
         $old_img_query = $conn->prepare("SELECT image FROM `menu_items` WHERE id = ?");
         $old_img_query->execute([$update_id]);
         $old_img = $old_img_query->fetch(PDO::FETCH_ASSOC);
         if($old_img && !empty($old_img['image']) && file_exists('../uploaded_img/'.$old_img['image'])){
            unlink('../uploaded_img/'.$old_img['image']);
         }

         $update_image = $conn->prepare("UPDATE `menu_items` SET image = ? WHERE id = ?");
         $update_image->execute([$image, $update_id]);
         move_uploaded_file($image_tmp_name, $image_folder);
      }
   }
   $message[] = 'dish updated successfully!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_product_image = $conn->prepare("SELECT image FROM `menu_items` WHERE id = ?");
   $delete_product_image->execute([$delete_id]);
   $fetch_delete_image = $delete_product_image->fetch(PDO::FETCH_ASSOC);
   unlink('../uploaded_img/'.$fetch_delete_image['image']);
   $delete_product = $conn->prepare("DELETE FROM `menu_items` WHERE id = ?");
   $delete_product->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
   $delete_cart->execute([$delete_id]);
   header('location:index.php');
   exit;
}

$menu_items = $conn->prepare("SELECT * FROM menu_items ORDER BY id DESC");
$menu_items->execute();
$hasItems = $menu_items->rowCount() > 0;

?>
<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <?php include 'includes/sidebar.php'; ?>

        <div class="content">
            <div class="container-fluid">
                <p class="text-center mt-5 fw-bolder fs-1">Menu</p>

                <div class="container">
                    <div class="row g-4"> 
                        <!-- Form 1 -->
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="bg-light rounded h-100 p-4">
                                <h6 class="mb-4">Starters</h6>
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="category" value="entree">
                                    <div class="mb-3">
                                        <label class="form-label">Dish Name</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Price</label>
                                        <input type="text" class="form-control" name="price" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="2" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ingredients</label>
                                        <textarea class="form-control" name="ingredients" rows="2" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="formFile" class="form-label">Dish Picture</label>
                                        <input class="form-control" type="file" id="formFile" name="image" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary" name="add_product">add</button>
                                </form>
                            </div>
                        </div>

                        <!-- Form 2 -->
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="bg-light rounded h-100 p-4">
                                <h6 class="mb-4">Main Course</h6>
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="category" value="main_course">
                                    <div class="mb-3">
                                        <label class="form-label">Dish Name</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Price</label>
                                        <input type="text" class="form-control" name="price" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="2" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ingredients</label>
                                        <textarea class="form-control" name="ingredients" rows="2" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="formFile" class="form-label">Dish Picture</label>
                                        <input class="form-control" type="file" id="formFile" name="image" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary" name="add_product">add</button>
                                </form>
                            </div>
                        </div>

                        <!-- Form 3 -->
                        <div class="col-sm-12 col-md-6 col-lg-4">
                            <div class="bg-light rounded h-100 p-4">
                                <h6 class="mb-4">Dessert</h6>
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="category" value="dessert">
                                    <div class="mb-3">
                                        <label class="form-label">Dish Name</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Price</label>
                                        <input type="text" class="form-control" name="price" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="2" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ingredients</label>
                                        <textarea class="form-control" name="ingredients" rows="2" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="formFile" class="form-label">Dish Picture</label>
                                        <input class="form-control" type="file" id="formFile" name="image" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary" name="add_product">add</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
            <div class="container mt-5">
                <h4 class="mb-4 text-center">Menu Items</h4>
                <?php if (!$hasItems): ?>
                    <div class="alert alert-info text-center p-5">
                        <h5 class="mb-3">🍽️ No dishes yet</h5>
                        <p>You did not create anything yet.</p>
                        <p class="fw-bold">  What are you waiting for start now by adding your first dish </p>
                    </div>
                <?php else: ?>
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Dish Name</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $menu_items->fetch(PDO::FETCH_ASSOC)) : ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= ucfirst(str_replace('_', ' ', $row['category'])) ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['price'] ?> TND</td>
                            <td>
                                <img src="../uploaded_img/<?= $row['image'] ?>" width="60" class="rounded">
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm me-2 text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>"><i class="fa fa-edit"></i> Edit</button>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id'] ?>"><i class="fa fa-trash"></i> Delete</button>
                                
                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="" method="POST" enctype="multipart/form-data">
                                                <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Dish - <?= htmlspecialchars($row['name']) ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-start">
                                                    <div class="mb-3">
                                                        <label class="form-label">Dish Name</label>
                                                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Price (TND)</label>
                                                        <input type="text" class="form-control" name="price" value="<?= htmlspecialchars($row['price']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Category</label>
                                                        <select class="form-select" name="category" required>
                                                            <option value="entree" <?= $row['category'] == 'entree' ? 'selected' : '' ?>>Starter / Entrée</option>
                                                            <option value="main_course" <?= $row['category'] == 'main_course' ? 'selected' : '' ?>>Main Course</option>
                                                            <option value="dessert" <?= $row['category'] == 'dessert' ? 'selected' : '' ?>>Dessert</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Description</label>
                                                        <textarea class="form-control" name="description" rows="3" required><?= htmlspecialchars($row['description']) ?></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Ingredients</label>
                                                        <textarea class="form-control" name="ingredients" rows="3" required><?= htmlspecialchars($row['ingredients']) ?></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Dish Picture (leave empty to keep current)</label>
                                                        <div class="mb-2">
                                                            <img src="../uploaded_img/<?= $row['image'] ?>" width="80" class="rounded border">
                                                        </div>
                                                        <input class="form-control" type="file" name="image">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" name="update_product" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Confirm Delete</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                Are you sure you want to delete <strong><?= htmlspecialchars($row['name']) ?></strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <a href="index.php?delete=<?= $row['id'] ?>" class="btn btn-danger">Yes, Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>  
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>