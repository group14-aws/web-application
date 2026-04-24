<?php

// Home Page

require_once 'config.php';
$page = isset($_GET['page']) ? $_GET['page'] : 'list';
$recipe_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Creates recipes
    
    if (isset($_POST['create_recipe'])) {
        
        $title = $_POST['title'];
        $description = $_POST['description'];
        $prep_time = $_POST['prep_time'];
        $cook_time = $_POST['cook_time'];
        $servings = $_POST['servings'];
        
        // Inputs recipe into database
        $sql = "INSERT INTO recipes (title, description, prep_time, cook_time, servings, image_url) 
                VALUES ('$title', '$description', '$prep_time', '$cook_time', '$servings', NULL)";
        mysqli_query($conn, $sql);
        
        // Gets the ID of recipe
        $new_recipe_id = mysqli_insert_id($conn);
        
        // Gets the ingredients of recipe
        $ingredients = array_filter(array_map('trim', explode('\n', $_POST['ingredients'])));
        $order = 0;
        foreach ($ingredients as $ingredient) {
            if ($ingredient !== '') {
                $sql = "INSERT INTO ingredients (recipe_id, ingredient_text, sort_order) 
                        VALUES ('$new_recipe_id', '$ingredient', '$order')";
                mysqli_query($conn, $sql);
                $order++;
            }
        }
        
        // Gets the instructions of recipe
        $instructions = array_filter(array_map('trim', explode('\n', $_POST['instructions'])));
        $step = 1;
        foreach ($instructions as $instruction) {
            if ($instruction !== '') {
                $sql = "INSERT INTO instructions (recipe_id, instruction_text, step_number) 
                        VALUES ('$new_recipe_id', '$instruction', '$step')";
                mysqli_query($conn, $sql);
                $step++;
            }
        }
        
        header("Location: index.php?page=detail&id=$new_recipe_id");
        exit();
    }
    
    // Update Recipes
    if (isset($_POST['update_recipe'])) {
        
        $recipe_id = $_POST['recipe_id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $prep_time = $_POST['prep_time'];
        $cook_time = $_POST['cook_time'];
        $servings = $_POST['servings'];
        
        // Updates the recipe
        $sql = "UPDATE recipes SET 
                title = '$title',
                description = '$description',
                prep_time = '$prep_time',
                cook_time = '$cook_time',
                servings = '$servings'
                WHERE id = '$recipe_id'";
        mysqli_query($conn, $sql);
        
        // Deletes old ingredients and instructions
        mysqli_query($conn, "DELETE FROM ingredients WHERE recipe_id = '$recipe_id'");
        mysqli_query($conn, "DELETE FROM instructions WHERE recipe_id = '$recipe_id'");
        
        // Adds new ingredients
        $ingredients = array_filter(array_map('trim', explode('\n', $_POST['ingredients'])));
        $order = 0;
        foreach ($ingredients as $ingredient) {
            if ($ingredient !== '') {
                $sql = "INSERT INTO ingredients (recipe_id, ingredient_text, sort_order) 
                        VALUES ('$recipe_id', '$ingredient', '$order')";
                mysqli_query($conn, $sql);
                $order++;
            }
        }
        
        // Adds new instructions
        $instructions = array_filter(array_map('trim', explode('\n', $_POST['instructions'])));
        $step = 1;
        foreach ($instructions as $instruction) {
            if ($instruction !== '') {
                $sql = "INSERT INTO instructions (recipe_id, instruction_text, step_number) 
                        VALUES ('$recipe_id', '$instruction', '$step')";
                mysqli_query($conn, $sql);
                $step++;
            }
        }
        
        header("Location: index.php?page=detail&id=$recipe_id");
        exit();
    }
    
    // Delete Recipes
    if (isset($_POST['delete_recipe'])) {
        $recipe_id = $_POST['recipe_id'];
        
        // Deletes the recipe
        mysqli_query($conn, "DELETE FROM recipes WHERE id = '$recipe_id'");
        
        header("Location: index.php?page=list");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Recipe Book</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="min-h-screen">
    <header class="header">
      <div class="container">
        <div class="header-content">
          <a href="index.php?page=list" class="header-brand" style="text-decoration: none; color: inherit;">
            <h1 class="header-title">
              <img src="images/recipe-app-logo.png" alt="Recipe App Logo" class="header-icon">
              My Recipe Book
            </h1>
          </a>
          
          <?php if ($page === 'list'): ?>
            <a href="index.php?page=add" class="btn-primary" style="text-decoration: none;">Add Recipe</a>
          <?php endif; ?>
        </div>
      </div>
    </header>
    <main class="main-content">
      <div class="container">
        <?php
        if ($page === 'list') {
            include 'pages/RecipesList.php';
            
        } elseif ($page === 'detail') {
            include 'pages/RecipeDetails.php';
            
        } elseif ($page === 'add') {
            include 'pages/CreateRecipes.php';
            
        } elseif ($page === 'edit') {
            include 'pages/CreateRecipes.php';
            
        } else {
            include 'pages/RecipesList.php';
        }
        ?>
      </div>
    </main>
    
  </div>
</body>
</html>
<?php
mysqli_close($conn);
?>