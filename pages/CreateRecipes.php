<?php

// Add New Recipes & Update Existing Recipes

// Checks if user is adding a new recipe 
// or updating an existing recipe
$is_editing = ($page === 'edit');

// If user wants to edit a recipe, 
// then the existing recipe data is displayed
if ($is_editing) {
    if (!$recipe_id) {
        header("Location: index.php?page=list");
        exit();
    }
    
    // Gets the recipe from database
    $sql = "SELECT * FROM recipes WHERE id = '$recipe_id'";
    $result = mysqli_query($conn, $sql);
    $recipe = mysqli_fetch_assoc($result);
    
    if (!$recipe) {
        header("Location: index.php?page=list");
        exit();
    }
    
    // Gets the ingredients from database
    $sql = "SELECT ingredient_text FROM ingredients WHERE recipe_id = '$recipe_id' ORDER BY sort_order";
    $result = mysqli_query($conn, $sql);
    $ingredients_list = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $ingredients_list[] = $row['ingredient_text'];
    }
    $ingredients_text = implode("\n", $ingredients_list);
    
    // Gets the instructions from database
    $sql = "SELECT instruction_text FROM instructions WHERE recipe_id = '$recipe_id' ORDER BY step_number";
    $result = mysqli_query($conn, $sql);
    $instructions_list = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $instructions_list[] = $row['instruction_text'];
    }
    $instructions_text = implode("\n", $instructions_list);
}
?>

<div class="view">
  <div class="form-card">
    
    <div class="section-header">
      <h2 class="section-title">
        <?php echo $is_editing ? 'Edit Recipe' : 'Add New Recipe'; ?>
      </h2>
      <div class="section-divider"></div>
    </div>

    <form method="POST" class="recipe-form">
      <?php if ($is_editing): ?>
        <input type="hidden" name="update_recipe" value="1">
        <input type="hidden" name="recipe_id" value="<?php echo $recipe['id']; ?>">
      <?php else: ?>
        <input type="hidden" name="create_recipe" value="1">
      <?php endif; ?>

      <div class="form-group">
        <label class="form-label">Recipe Title</label>
        <input type="text" name="title" class="form-input" value="<?php echo $is_editing ? htmlspecialchars($recipe['title'], ENT_QUOTES, 'UTF-8') : ''; ?>">
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-textarea" rows="3">
        <?php echo $is_editing ? htmlspecialchars($recipe['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Preparation Time</label>
          <input type="number" name="prep_time" class="form-input" min="0" value="<?php echo $is_editing ? $recipe['prep_time'] : ''; ?>">
        </div>
        
        <div class="form-group">
          <label class="form-label">Cooking Time</label>
          <input type="number" name="cook_time" class="form-input" min="0" value="<?php echo $is_editing ? $recipe['cook_time'] : ''; ?>">
        </div>
        
        <div class="form-group">
          <label class="form-label">Servings</label>
          <input type="number" name="servings" class="form-input" min="1" value="<?php echo $is_editing ? $recipe['servings'] : ''; ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Ingredients</label>
        <textarea name="ingredients" class="form-textarea" rows="6"><?php echo $is_editing ? htmlspecialchars($ingredients_text, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Instructions</label>
        <textarea name="instructions" class="form-textarea" rows="6"><?php echo $is_editing ? htmlspecialchars($instructions_text, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-submit">
          <?php echo $is_editing ? 'Update Recipe' : 'Add Recipe'; ?>
        </button>
        
        <a href="index.php?page=<?php echo $is_editing ? 'detail&id=' . $recipe['id'] : 'list'; ?>" 
           class="btn-cancel" 
           style="text-decoration: none; text-align: center; display: block;">Cancel
        </a>
      </div>
    </form>
  </div>
</div>