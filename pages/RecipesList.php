<?php

// Recipes List

// Gets recipes from database
$sql = "SELECT * FROM recipes ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$recipe_count = mysqli_num_rows($result);
?>

<div class="view">
  <div class="section-header">
    <h2 class="section-title">All Recipes</h2>
    <div class="section-divider"></div>
  </div>
  
  <?php if ($recipe_count === 0): ?>
    <div class="empty-state">
      <div class="empty-icon">No Recipes</div>
      <p class="empty-text">No recipes yet. Add your first recipe to get started!</p>
      <div class="section-icon-container">
        <img src="images/add-recipe-icon.png" alt="Add Recipe Icon" class="section-icon">
      </div>
    </div>
    
  <?php else: ?>
    <div class="recipe-grid">
      <?php while ($recipe = mysqli_fetch_assoc($result)): ?>
        <a href="index.php?page=detail&id=<?php echo $recipe['id']; ?>" 
           class="recipe-card" 
           style="text-decoration: none; color: inherit;">
          
          <div class="recipe-content">
            <h3 class="recipe-title"><?php echo htmlspecialchars($recipe['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="recipe-description"><?php echo htmlspecialchars($recipe['description'], ENT_QUOTES, 'UTF-8'); ?></p>
            
            <div class="recipe-meta">
              <div class="recipe-meta-item">
                <span><?php echo $recipe['prep_time'] + $recipe['cook_time']; ?> min</span>
              </div>
              
              <div class="recipe-meta-item">
                <span><?php echo $recipe['servings']; ?> servings</span>
              </div>
            </div>
          </div>
        </a>
      <?php endwhile; ?>
      
    </div>
  <?php endif; ?>
</div>