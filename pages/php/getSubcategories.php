<?php
require_once "db.php";

if (isset($_POST['category_id'])) {
    $categoryId = $_POST['category_id'];
    
    try {
        // Determine which function to call based on category ID
        switch ($categoryId) {
            case 1:
                $subcategories = showSubCatCold();
                break;
            case 2:
                $subcategories = showHotDrinksSub();
                break;
            case 3:
                $subcategories = showSubDessert();
                break;
            case 4:
                $subcategories = showSubFastFoodMenu();
                break;
            case 5:
                $subcategories = showSubPastaMenu();
                break;
            case 6:
                $subcategories = showSubFoodMenu();
                break;
            default:
                $subcategories = [];
                break;
        }
        
        // Generate the options HTML
        $options = '<option disabled selected><sub>Please select a Sub Category</sub></option>';
        
        if (!empty($subcategories)) {
            foreach ($subcategories as $row) {
                if (is_array($row)) {
                    $options .= '<option value="' . htmlspecialchars($row['subcat_id']) . '">' . 
                                htmlspecialchars($row['subName']) . '</option>';
                }
            }
        } else {
            $options .= '<option value="">No Subcategories Available</option>';
        }
        
        echo $options;
    } catch (PDOException $e) {
        echo '<option value="">Error loading subcategories</option>';
    }
} else {
    echo '<option value="">Invalid request</option>';
}
?>