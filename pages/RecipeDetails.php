<?php

// Recipe Details

if (!$recipe_id) {
    header("Location: index.php?page=list");
    exit();
}

// Gets recipe from database
$sql = "SELECT * FROM recipes WHERE id = '$recipe_id'";
$result = mysqli_query($conn, $sql);
$recipe = mysqli_fetch_assoc($result);

if (!$recipe) {
    header("Location: index.php?page=list");
    exit();
}

// Gets ingredients for the recipe
$sql = "SELECT * FROM ingredients WHERE recipe_id = '$recipe_id' ORDER BY sort_order";
$ingredients_result = mysqli_query($conn, $sql);

// Gets instructions for the recipe
$sql = "SELECT * FROM instructions WHERE recipe_id = '$recipe_id' ORDER BY step_number";
$instructions_result = mysqli_query($conn, $sql);
?>

<div class="view">

  <a href="index.php?page=list" class="btn-back" style="text-decoration: none;">Back to Recipes</a>

  <div class="recipe-detail-card">

    <?php if (!empty($recipe['image_url'])): ?>
      <div class="recipe-detail-image">
        <img src="<?php echo htmlspecialchars($recipe['image_url'], ENT_QUOTES, 'UTF-8'); ?>" 
             alt="<?php echo htmlspecialchars($recipe['title'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>
    <?php endif; ?>

    <div class="recipe-detail-content">
      
      <div class="recipe-detail-header">
        <div class="recipe-detail-info">
          <h1 class="recipe-detail-title"><?php echo htmlspecialchars($recipe['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
          <p class="recipe-detail-description"><?php echo htmlspecialchars($recipe['description'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        
        <div class="recipe-actions">
          <a href="index.php?page=edit&id=<?php echo $recipe['id']; ?>" class="btn-icon btn-edit" title="Edit recipe">Edit Recipe</a>
          <form method="POST" style="display: inline;" 
                onsubmit="return confirm('Are you sure you want to delete this recipe?');">
            <input type="hidden" name="delete_recipe" value="1">
            <input type="hidden" name="recipe_id" value="<?php echo $recipe['id']; ?>">
            <button type="submit" class="btn-icon btn-delete" title="Delete recipe">Delete Recipe</button>
          </form>
        </div>
      </div>

      <div class="recipe-stats">
        <div class="recipe-stat" style="background: #fef3c7;">
          <div>
            <div class="stat-label">Preparation Time</div>
            <div class="stat-value"><?php echo $recipe['prep_time']; ?> min</div>
          </div>
        </div>
        
        <div class="recipe-stat" style="background: #fed7aa;">
          <div>
            <div class="stat-label">Cooking Time</div>
            <div class="stat-value"><?php echo $recipe['cook_time']; ?> min</div>
          </div>
        </div>
        
        <div class="recipe-stat" style="background: #d9f99d;">
          <div>
            <div class="stat-label">Number of Servings</div>
            <div class="stat-value"><?php echo $recipe['servings']; ?></div>
          </div>
        </div>
      </div>

      <div class="recipe-sections">
        
        <div class="recipe-section">
          <div class="recipe-section-header">
            <h2 class="recipe-section-title">Ingredients</h2>
          </div>
          <div class="ingredients-list">
            <?php while ($ingredient = mysqli_fetch_assoc($ingredients_result)): ?>
              <div class="ingredient-item">
                <span><?php echo htmlspecialchars($ingredient['ingredient_text'], ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
            <?php endwhile; ?>
          </div>
        </div>

        <div class="recipe-section">
          <div class="recipe-section-header">
            <h2 class="recipe-section-title">Instructions</h2>
          </div>
          <div class="instructions-list">
            <?php while ($instruction = mysqli_fetch_assoc($instructions_result)): ?>
              <div class="instruction-item">
                <span class="instruction-text"><?php echo htmlspecialchars($instruction['instruction_text'], ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
            <?php endwhile; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>