<?php
session_start();

//  Step 1: Display the Product List
$products = [
    [
        'id' => 1,
        'name' => 'Smartphone',
        'description' => 'A smartphone with good features',
        'price' => 299.99,
        'category' => 'Electronics'
    ],
    [
        'id' => 2,
        'name' => 'Notebook',
        'description' => 'A4 lined notebook',
        'price' => 2.50,
        'category' => 'Stationery'
    ]
];

// Step 2: Add Product Form:
$errors = [];
$submittedData = ['name'=>'','description'=>'','price'=>'','category'=>''];
$successMessage = '';

// Step 3: Form Validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize POST data
    $submittedData['name'] = trim($_POST['name']);
    $submittedData['description'] = trim($_POST['description']);
    $submittedData['price'] = trim($_POST['price']);
    $submittedData['category'] = trim($_POST['category']);

     //  Step 4: Data Persistence
    if (empty($submittedData['name'])) {
        $errors['name'] = "Product name is required.";
    }
    if (empty($submittedData['description'])) {
        $errors['description'] = "Description is required.";
    }
    if (empty($submittedData['price'])) {
        $errors['price'] = "Price is required.";
    } elseif (!is_numeric($submittedData['price']) || $submittedData['price'] <= 0) {
        $errors['price'] = "Price must be a positive number.";
    }
    if (empty($submittedData['category'])) {
        $errors['category'] = "Category is required.";
    }

    // If no errors, add the product
    if (empty($errors)) {
        $newId = end($products)['id'] + 1;
        $products[] = [
            'id' => $newId,
            'name' => $submittedData['name'],
            'description' => $submittedData['description'],
            'price' => (float)$submittedData['price'],
            'category' => $submittedData['category']
        ];
        $successMessage = "Product added successfully!";
        $submittedData = ['name'=>'','description'=>'','price'=>'','category'=>''];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Inventory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

<h1 class="mb-4">Product Inventory — PHP Assignment</h1>

<!-- Step 5: User Feedback -->
<?php if($successMessage): ?>
<div class="alert alert-success"><?php echo $successMessage; ?></div>
<?php endif; ?>

<?php if(!empty($errors)): ?>
<?php foreach($errors as $error): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endforeach; ?>
<?php endif; ?>

<!-- Product Table -->
<h2 class="mb-3">Product List</h2>
<table class="table table-striped">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Description</th>
<th>Price ($)</th>
<th>Category</th>
</tr>
</thead>
<tbody>
<?php foreach ($products as $product): ?>
<tr>
<td><?php echo htmlspecialchars($product['id']); ?></td>
<td><?php echo htmlspecialchars($product['name']); ?></td>
<td><?php echo htmlspecialchars($product['description']); ?></td>
<td><?php echo number_format($product['price'], 2); ?></td>
<td><?php echo htmlspecialchars($product['category']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<!-- Add Product Form -->
<h2 class="mt-5 mb-3">Add New Product</h2>
<form method="POST" action="">
  <!-- Name -->
  <div class="mb-3">
    <label for="name" class="form-label">Product Name</label>
    <input type="text" name="name" id="name" 
           class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
           value="<?php echo htmlspecialchars($submittedData['name']); ?>">
    <?php if(isset($errors['name'])): ?>
    <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
    <?php endif; ?>
  </div>

  <!-- Description -->
  <div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" id="description" 
              class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($submittedData['description']); ?></textarea>
    <?php if(isset($errors['description'])): ?>
    <div class="invalid-feedback"><?php echo $errors['description']; ?></div>
    <?php endif; ?>
  </div>

  <!-- Price -->
  <div class="mb-3">
    <label for="price" class="form-label">Price ($)</label>
    <input type="text" name="price" id="price" 
           class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" 
           value="<?php echo htmlspecialchars($submittedData['price']); ?>">
    <?php if(isset($errors['price'])): ?>
    <div class="invalid-feedback"><?php echo $errors['price']; ?></div>
    <?php endif; ?>
  </div>

  <!-- Category -->
  <div class="mb-3">
    <label for="category" class="form-label">Category</label>
    <select name="category" id="category" 
            class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>">
      <option value="">-- Select Category --</option>
      <option value="Electronics" <?php if($submittedData['category']=='Electronics') echo 'selected'; ?>>Electronics</option>
      <option value="Stationery" <?php if($submittedData['category']=='Stationery') echo 'selected'; ?>>Stationery</option>
      <option value="Clothing" <?php if($submittedData['category']=='Clothing') echo 'selected'; ?>>Clothing</option>
    </select>
    <?php if(isset($errors['category'])): ?>
    <div class="invalid-feedback"><?php echo $errors['category']; ?></div>
    <?php endif; ?>
  </div>

  <button type="submit" class="btn btn-primary">Add Product</button>
</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

