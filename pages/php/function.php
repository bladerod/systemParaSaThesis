<?php

use LDAP\Result;

include_once "db.php";
function removeSpecialChars($string) {
  return preg_replace('/[^a-zA-Z0-9\s\-\.]/', '', $string);
}
function displayMembers(){
  global $conn;
  try {
    $query = "SELECT members_id, `name`, email, birthdate, gender, rfid_code, createdIn, validityPeriod, isActive, isDeleted, md5(members_id) FROM vwmembership WHERE isActive = 1 ORDER BY members_id DESC";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (\PDOException $th) {
    echo "Error: ".$th->getMessage();
  }
}

function displayMembersCount(){
  global $conn;
  try {
    // Query to get total active members
    $query = "SELECT COUNT(*) as member_count FROM membership WHERE isActive = 1";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt;

} catch (PDOException $e) {
    echo "Error: ".$e->getMessage();
}
}

function getEmployeeById($employeeId) {
    global $conn; // Assuming you have a PDO connection variable
    
    $sql = "SELECT employee_id, fname, lname, phone_number FROM employee WHERE employee_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$employeeId]);
    
    if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    return null;
}

function displayProduct(){
  try {
    global $conn;
    $query = "SELECT * FROM vwproduct WHERE isActive = 1 ORDER BY product_id DESC";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error : " . $th->getMessage();
  }
    
}

function tax_rate(){
  global $conn;
  try {
    $query = "SELECT * FROM vat";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error: " .$th->getMessage();
  }
}

function getTaxRateHistory() {
    global $conn;
    try {
        $query = "SELECT th.*, e.fname, e.lname 
                  FROM tax_rate_history th 
                  JOIN employee e ON th.employee_id = e.employee_id 
                  ORDER BY th.change_date DESC";
        $result = $conn->prepare($query);
        $result->execute();
        return $result;
    } catch (PDOException $th) {
        error_log("Error getting tax rate history: " . $th->getMessage());
        return false;
    }
}

function logTaxRateChange($old_rate, $new_rate, $employee_id) {
    global $conn;
    try {
        $query = "INSERT INTO tax_rate_history (old_rate, new_rate, employee_id, change_date) 
                  VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($query);
        return $stmt->execute([$old_rate, $new_rate, $employee_id]);
    } catch (PDOException $th) {
        error_log("Error logging tax rate change: " . $th->getMessage());
        return false;
    }
}

function getVoidedTransactions() {
  global $conn;
  try {
    $query = "SELECT * FROM vwtransaction where `status` = 2 ORDER BY transact_id DESC";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (\PDOException $th) {
    echo "Error: ".$th->getMessage();
  }
}

function saleReport(){
  global $conn;
  try {
    $query = "SELECT * FROM vwtransaction where `status` = 0 ORDER BY transact_id DESC";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (\PDOException $th) {
    echo "Error: ".$th->getMessage();
  }
}

function cleanText($str){
  $strClean=trim($str);
  $strClean=htmlspecialchars($strClean);
  return $strClean;
}
function getProductSizes($productName) {
  global $conn;
  try {
      $query = "SELECT 
                  p.product_id,
                  p.prodName,
                  s.size_id, 
                  s.sizes as size, 
                  p.price
                FROM product p
                JOIN sizes s ON p.size_id = s.size_id
                WHERE p.prodName = ?";
      $stmt = $conn->prepare($query);
      $stmt->execute([$productName]);
      return $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (PDOException $th) {
      error_log("Error getting product sizes: " . $th->getMessage());
      return [];
  }
}
function displayEmployee(){
  try {
    global $conn;
    $query = "SELECT * FROM vwemployee WHERE isActive = 1 ORDER BY employee_id DESC";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error : " . $th->getMessage();
  }
}


function renewMembership($member_id, $renewal_fee, $employee_id) {
    global $conn;
    
    try {
        $conn->beginTransaction();

        // Get current membership details
        $query = "SELECT validityPeriod FROM membership WHERE members_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$member_id]);
        $member = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$member) {
            throw new Exception("Member not found");
        }

        $old_expiry = $member['validityPeriod'];
        
        // Calculate new expiry (1 year from now)
        $new_expiry = date('Y-m-d', strtotime('+1 year'));
        
        // Update membership validity period
        $update_query = "UPDATE membership SET validityPeriod = ? WHERE members_id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->execute([$new_expiry, $member_id]);
        
        if ($update_stmt->rowCount() === 0) {
            throw new Exception("Failed to update membership validity");
        }
        
        // Insert renewal record
        $renewal_query = "INSERT INTO membership_renewals 
                         (members_id, renewal_date, renewal_fee, old_expiry, new_expiry, processed_by) 
                         VALUES (?, NOW(), ?, ?, ?, ?)";
        $renewal_stmt = $conn->prepare($renewal_query);
        $renewal_stmt->execute([
            $member_id,
            $renewal_fee,
            $old_expiry,
            $new_expiry,
            $employee_id
        ]);
        
        $renewal_id = $conn->lastInsertId();
        
        $conn->commit();
        
        return [
            'success' => true,
            'message' => 'Membership renewed successfully',
            'renewal_id' => $renewal_id,
            'new_expiry' => $new_expiry
        ];
        
    } catch (Exception $e) {
        $conn->rollBack();
        error_log("Membership renewal error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

function saveTransaction($data) {
    global $conn;
    try {
        // Begin transaction
        $conn->beginTransaction();

        $orderJson = is_array($data['order']) ? json_encode($data['order']) : $data['order'];
        $paymentDetails = is_array($data['paymentDetails']) ? $data['paymentDetails'] : json_decode($data['paymentDetails'], true);
        
        // Calculate total payment amount
        $totalPaid = array_reduce($paymentDetails, function($sum, $payment) {
            return $sum + $payment['amount'];
        }, 0);

        $orderItems = json_decode($orderJson, true);
        // Validate ingredients availability
        foreach ($orderItems as $item) {
            if (isset($item['productId']) || isset($item['product_id'])) {
                $productId = $item['productId'] ?? $item['product_id'];
                $check = canMakeProduct($productId, $item['quantity']);
                if (!$check['can_make']) {
                    throw new Exception("Insufficient ingredients for " . htmlspecialchars($item['name'] ?? 'Unknown') . ". Available: " . $check['available'] . ", Required: " . $check['required']);
                }
            }
        }

        // Check if this is an update of an existing transaction
        if (!empty($data['transact_id'])) {
            $updateData = [
                'transact_id' => $data['transact_id'],
                'orderType' => $data['orderType'] ?? 'dinein',
                'order' => $orderJson,
                'total' => $data['total'],
                'discountType' => $data['discountType'] ?? null,
                'discountAmount' => $data['discountAmount'] ?? 0,
                'customerName' => $data['customerName'] ?? 'Walk-in',
                'members_id' => $data['members_id'] ?? null,
                'employee_id' => $_SESSION['employee_id'] ?? null,
                'status' => 0
            ];

            $updateQuery = "UPDATE transactiontb SET 
                          orderType = :orderType,
                          `order` = :order,
                          total = :total,
                          discountType = :discountType,
                          discountAmount = :discountAmount,
                          customerName = :customerName,
                          members_id = :members_id,
                          employee_id = :employee_id,
                          status = :status,
                          date = CURDATE(),
                          time = CURTIME()
                        WHERE transact_id = :transact_id";
            $stmt = $conn->prepare($updateQuery);
            $stmt->execute($updateData);
            $transaction_id = $data['transact_id'];

            // Delete existing payment details
            $deletePayments = $conn->prepare("DELETE FROM payment_details WHERE transaction_id = :transaction_id");
            $deletePayments->execute(['transaction_id' => $transaction_id]);
        } else {
            $transactionData = [
                'transactionID' => $data['transactionID'],
                'orderType' => $data['orderType'] ?? 'dinein',
                'order' => $orderJson,
                'total' => $data['total'],
                'discountType' => $data['discountType'] ?? null,
                'discountAmount' => $data['discountAmount'] ?? 0,
                'customerName' => $data['customerName'] ?? 'Walk-in',
                'members_id' => $data['members_id'] ?? null,
                'employee_id' => $_SESSION['employee_id'] ?? null,
                'status' => 0
            ];

            $insertQuery = "INSERT INTO transactiontb (
                          transactionID, orderType, `order`, total, discountType, discountAmount, 
                          customerName, members_id, employee_id, date, time, status
                        ) VALUES (
                          :transactionID, :orderType, :order, :total, :discountType, :discountAmount, 
                          :customerName, :members_id, :employee_id, CURDATE(), CURTIME(), :status
                        )";
            $stmt = $conn->prepare($insertQuery);
            $stmt->execute($transactionData);
            $transaction_id = $conn->lastInsertId();
        }

        // Save payment details
        foreach ($paymentDetails as $payment) {
            $paymentData = [
                'transaction_id' => $transaction_id,
                'payment_method' => $payment['method'],
                'amount' => $payment['amount'],
                'reference_number' => $payment['reference'] ?? null,
                'change_amount' => $payment['change'] ?? 0
            ];
            $paymentQuery = "INSERT INTO payment_details (
                            transaction_id, payment_method, amount, reference_number, change_amount
                          ) VALUES (
                            :transaction_id, :payment_method, :amount, :reference_number, :change_amount
                          )";
            $stmt = $conn->prepare($paymentQuery);
            $stmt->execute($paymentData);

            if ($payment['method'] === 'membership' && !empty($data['members_id'])) {
                $updateBalance = $conn->prepare("UPDATE membership SET balance = balance - :amount WHERE members_id = :members_id");
                $updateBalance->execute([
                    'amount' => $payment['amount'],
                    'members_id' => $data['members_id']
                ]);
                if ($updateBalance->rowCount() === 0) {
                    throw new Exception("Failed to update membership balance");
                }
            }
        }

        // Process ingredient consumption for each product
        foreach ($orderItems as $item) {
            if (isset($item['productId']) || isset($item['product_id'])) {
                $productId = $item['productId'] ?? $item['product_id'];
                // Skip special items like membership_load
                if ($productId === 'membership') {
                    continue;
                }
                $quantity = $item['quantity'] ?? 1;
                $sugarLevel = $item['sugarLevel'] ?? '100%'; // Get sugar level from order item
                
                error_log("Processing product consumption - ID: $productId, Qty: $quantity, Sugar: $sugarLevel");
                
                // Debug: show ingredients before consumption
                debugProductIngredients($productId);
                
                if (!consumeIngredientsForProduct($productId, $quantity, $sugarLevel)) {
                    throw new Exception("Failed to update ingredient stock for product: " . ($item['name'] ?? 'Unknown'));
                }
            }
        }

        error_log("Processing membership load - Member ID: " . $data['members_id']);
        error_log("Order items count: " . count($orderItems));

        // Handle membership load
       if (!empty($data['members_id'])) {
            $loadAmount = 0;
            $loadFound = false;

            foreach ($orderItems as $item) {
                $productId = $item['productId'] ?? $item['product_id'] ?? null;
                
                if ($productId === 'membership_renewal') {
                    // This transaction includes a membership renewal
                    // The renewal was already processed in renewMembership.php,
                    // so we just need to link the transaction to the renewal record
                    $renewalFee = floatval($item['price'] ?? 0);
                    
                    if ($renewalFee > 0) {
                        // Update the latest renewal record for this member with the transaction ID
                        $updateRenewalQuery = "UPDATE membership_renewals 
                                              SET transaction_id = ? 
                                              WHERE members_id = ? 
                                              AND renewal_fee = ?
                                              ORDER BY renewal_id DESC 
                                              LIMIT 1";
                        $updateRenewalStmt = $conn->prepare($updateRenewalQuery);
                        $updateRenewalStmt->execute([$transaction_id, $data['members_id'], $renewalFee]);
                        
                        error_log("Linked renewal to transaction: Member {$data['members_id']}, Transaction: $transaction_id");
                    }
                    break;
                }
                // FIX: Check for both possible product IDs for membership load
                if ($productId === 'membership_load' || $productId === 'membership') {
                    // FIX: Get the price directly from the item
                    $loadAmount = floatval($item['price'] ?? 0);
                    
                    // If price is 0, try to get from total
                    if ($loadAmount <= 0) {
                        $loadAmount = floatval($item['total'] ?? 0);
                    }
                    
                    error_log("Found membership load item - Product ID: $productId, Amount: $loadAmount");
                    
                    if ($loadAmount > 0) {
                        $loadFound = true;
                        break;
                    }
                }
            }

            if ($loadFound && $loadAmount > 0) {
                try {
                    // 1. Verify member exists
                    $stmt = $conn->prepare("SELECT members_id, balance FROM membership WHERE members_id = ?");
                    $stmt->execute([$data['members_id']]);
                    $member = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$member) {
                        throw new Exception("Member ID {$data['members_id']} not found.");
                    }

                    error_log("Current balance for member {$data['members_id']}: {$member['balance']}");
                    error_log("Adding load amount: $loadAmount");

                    // 2. Add load to balance
                    $stmt = $conn->prepare("UPDATE membership SET balance = balance + ? WHERE members_id = ?");
                    $stmt->execute([$loadAmount, $data['members_id']]);
                    
                    if ($stmt->rowCount() === 0) {
                        error_log("No rows updated for member balance. members_id: {$data['members_id']}, load: $loadAmount");
                        throw new Exception("Failed to update member balance");
                    }

                    // 3. Log the load
                    $stmt = $conn->prepare("
                        INSERT INTO membership_loads (members_id, amount, loaded_by, load_date) 
                        VALUES (?, ?, ?, NOW())
                    ");
                    $stmt->execute([
                        $data['members_id'],
                        $loadAmount,
                        $_SESSION['employee_id'] ?? null
                    ]);

                    error_log("Membership load SUCCESS: Member {$data['members_id']}, +₱{$loadAmount}");

                } catch (Exception $e) {
                    error_log("Membership load failed: " . $e->getMessage());
                    // Don't fail the whole transaction — just log and continue
                }
            } else {
                error_log("No valid membership load found. Load found: " . ($loadFound ? 'true' : 'false') . ", Amount: $loadAmount");
            }
        } else {
            error_log("No member ID provided for potential membership load");
        }

        $conn->commit();
        return [
            'success' => true,
            'message' => 'Transaction saved successfully',
            'transaction_id' => $transaction_id,
            'was_held_order' => !empty($data['transact_id']),
            'payment_details' => $paymentDetails,
            'membership_load_added' => isset($loadAmount) ? $loadAmount : 0
        ];
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log("Database Error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage(),
            'error_code' => $e->getCode()
        ];
    } catch (Exception $e) {
        $conn->rollBack();
        error_log("Transaction Error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

// Add this temporary function to function.php and run it once
function addSugarToAllDrinks() {
    global $conn;
    
    // Get all active drink products (categories 1 and 2 - Cold and Hot drinks)
    $query = "SELECT product_id FROM product WHERE category_id IN (1, 2) AND isActive = 1 AND isDeleted = 0";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $product) {
        $product_id = $product['product_id'];
        
        // Check if sugar already exists for this product
        $checkQuery = "SELECT id FROM product_ingredients WHERE product_id = ? AND ingredient_id = 10";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$product_id]);
        
        if ($checkStmt->rowCount() === 0) {
            // Add sugar with quantity 0 (we'll use sugar_grams dynamically)
            $insertQuery = "INSERT INTO product_ingredients (product_id, ingredient_id, quantity) VALUES (?, 10, 0)";
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->execute([$product_id]);
            error_log("Added sugar to product ID: $product_id");
        }
    }
    
    error_log("Completed adding sugar to all drink products");
}

addSugarToAllDrinks();
function showSubCat(){
  try {
    global $conn; 
    $query = "SELECT * FROM vwcategory";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error : ".$th->getMessage();
  }
}
function vatable(){
  try {
    global $conn; 
    $query = "SELECT * FROM vatable";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error : ".$th->getMessage();
  }
}

function showStatus(){
  try {
    global $conn;
    $query = "SELECT * FROM `status`";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error: ".$th->getMessage();
  }
}
function showCategory(){
  
  try {
    global $conn;
    $query = "SELECT * FROM category";
    $result = $conn->prepare($query);
    $result->execute();
    $data = $result->fetchAll(PDO::FETCH_ASSOC);
    return $data;
  } catch (PDOException $th) {
    echo "Error : " . $th->getMessage();
  }
    
}

function showSizes(){
  try {
    global $conn;
    $query = "SELECT size_id, sizes FROM sizes";
    $result = $conn->prepare($query);
    $result->execute();
    $data = $result->fetchAll(PDO::FETCH_ASSOC);
    return $data;
  } catch (PDOException $th) {
    echo "Error : " . $th->getMessage();
  }
    
}


function showGender(){
  global $conn;
  try {
    $query = "SELECT * FROM gender";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error : ".$th->getMessage();
  }
}

function showSubCatCold(){
  global $conn;
  try {
    $query ="SELECT subcat_id, category_id, category, subName  FROM vwcategory WHERE category_id = 1";
    $result = $conn->prepare($query);
    $result->execute();
    $data = $result->fetchAll(PDO::FETCH_ASSOC);
    return $data; 
  } catch (PDOException $th) {
    echo "Error : ".$th->getMessage();
  }
}
function showHotDrinksSub(){
  global $conn;
  try {
    $query ="SELECT *  FROM vwcategory WHERE category_id = 2";
    $result = $conn->prepare($query);
    $result->execute();
    $data = $result->fetchAll(PDO::FETCH_ASSOC);
    return $data; 
  } catch (PDOException $th) {
    echo "Error : ".$th->getMessage();
  }
}
function showSubDessert(){
  global $conn;
  try {
    $query ="SELECT *  FROM vwcategory WHERE category_id = 3";
    $result = $conn->prepare($query);
    $result->execute();
    $data = $result->fetchAll(PDO::FETCH_ASSOC);
    return $data; 
  } catch (PDOException $th) {
    echo "Error : ".$th->getMessage();
  }
}
function showSubFastFoodMenu() {
  global $conn;
  try {
      $query = "SELECT subcat_id, category_id, category, subName FROM vwcategory WHERE category_id = 4";
      error_log("Running query: " . $query); // Debug logging
      $result = $conn->prepare($query);
      $result->execute();
      $data = $result->fetchAll(PDO::FETCH_ASSOC);
      error_log("Results: " . print_r($data, true)); // Debug logging
      return $data; 
  } catch (PDOException $th) {
      error_log("Error in showSubFastFoodMenu: " . $th->getMessage());
      return [];
  }
}
function showSubPastaMenu() {
  global $conn;
  try {
      $query = "SELECT subcat_id, category_id, category, subName FROM vwcategory WHERE category_id = 5";
      error_log("Running query: " . $query); // Debug logging
      $result = $conn->prepare($query);
      $result->execute();
      $data = $result->fetchAll(PDO::FETCH_ASSOC);
      error_log("Results: " . print_r($data, true)); // Debug logging
      return $data; 
  } catch (PDOException $th) {
      error_log("Error in showSubPastaMenu: " . $th->getMessage());
      return [];
  }
}
function showSubFoodMenu(){
  global $conn;
  try {
    $query ="SELECT *  FROM vwcategory WHERE category_id = 6";
    $result = $conn->prepare($query);
    $result->execute();
    $data = $result->fetchAll(PDO::FETCH_ASSOC);
    return $data; 
  } catch (PDOException $th) {
    echo "Error : ".$th->getMessage();
  }
}
function addProdType(){
  global $conn;
  $prodType = isset($_POST['productType']) ? ucfirst(removeSpecialChars(trim($_POST['productType']))) : '';
  $status_id = isset($_POST['status_id']) ? (int)$_POST['status_id'] : 0;
  
  try {
    // Validate inputs
    if (empty($prodType)) {
      throw new Exception("Category name is required");
    }
    
    if ($status_id === 0) {
      throw new Exception("Status is required");
    }
    
    $sqlProdAdd = "INSERT INTO category (category, status) VALUES (?, ?)";
    $result = $conn->prepare($sqlProdAdd);
    $result->execute([$prodType, $status_id]); 
    
    // Success message
    $_SESSION['success_message'] = "Category added successfully!";
    header("Location: category.php");
    exit;
    
  } catch (PDOException $th) {
    $_SESSION['error_message'] = "Database error: " . $th->getMessage();
    header("Location: category.php");
    exit;
  } catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
    header("Location: category.php");
    exit;
  }
}

function addSubProdType(){
  global $conn;
  $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
  $subCategory = isset($_POST['subCat']) ? ucfirst(removeSpecialChars(trim($_POST['subCat']))) : '';
  $status_id = isset($_POST['status_id']) ? (int)$_POST['status_id'] : 0;
  
  try {
    // Validate inputs
    if ($category_id === 0) {
      throw new Exception("Category is required");
    }
    
    if (empty($subCategory)) {
      throw new Exception("Sub category name is required");
    }
    
    if ($status_id === 0) {
      throw new Exception("Status is required");
    }
    
    $sqlProdAdd = "INSERT INTO subcat_tb (cat_id, subName, status) VALUES (?, ?, ?)";
    $result = $conn->prepare($sqlProdAdd);
    $result->execute([$category_id, $subCategory, $status_id]); 
    
    // Success message
    $_SESSION['success_message'] = "Sub category added successfully!";
    header("Location: category.php");
    exit;
    
  } catch (PDOException $th) {
    $_SESSION['error_message'] = "Database error: " . $th->getMessage();
    header("Location: category.php");
    exit;
  } catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
    header("Location: subCategory.php");
    exit;
  }
}
function showRole(){
  global $conn;
  try {
    $query = "SELECT * FROM `role`";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error : ".$th->getMessage();
  }
}

function updateMember() {
    global $conn;
    try {
        if (isset($_POST['update_member'])) {
            if (!isset($_GET['members_id'])) {
                throw new Exception("Member ID is missing in the URL.");
            }

            // Get the MD5 hashed ID from URL
            $hashed_id = $_GET['members_id'];
            
            // Find actual member ID by comparing MD5 hashes
            $stmt = $conn->prepare("SELECT members_id FROM membership");
            $stmt->execute();
            $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $actual_id = null;
            foreach ($members as $member) {
                if (md5($member['members_id']) === $hashed_id) {
                    $actual_id = $member['members_id'];
                    break;
                }
            }
            
            if (!$actual_id) {
                throw new Exception("Invalid member ID.");
            }

            // Get and validate form data
            $fname = ucfirst(trim($_POST['fname']));
            $lname = ucfirst(trim($_POST['lname']));
            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
            $birthdate = $_POST['birthdate'];
            $gender = $_POST['gender'];
            $rfid_code = trim($_POST['rfid_code']);
            $valid_from = $_POST['valid_from'];
            $valid_to = $_POST['valid_to'];

            if (!$email) {
                throw new Exception("Please enter a valid email address.");
            }

            // Validate dates
            if (strtotime($valid_from) > strtotime($valid_to)) {
                throw new Exception("Valid From date must be before Valid To date.");
            }

            // Check for duplicate email
            $emailCheck = $conn->prepare("SELECT members_id FROM membership WHERE email = ? AND members_id != ?");
            $emailCheck->execute([$email, $actual_id]);
            if ($emailCheck->rowCount() > 0) {
                throw new Exception("Email already exists for another member.");
            }

            // Check for duplicate RFID
            $rfidCheck = $conn->prepare("SELECT members_id FROM membership WHERE rfid_code = ? AND members_id != ?");
            $rfidCheck->execute([$rfid_code, $actual_id]);
            if ($rfidCheck->rowCount() > 0) {
                throw new Exception("RFID code already exists for another member.");
            }

            // Update member record
            $query = "UPDATE membership SET 
                     fname = ?, 
                     lname = ?, 
                     email = ?, 
                     birthdate = ?, 
                     gender = ?,
                     rfid_code = ?,
                     createdIn = ?,
                     validityPeriod = ? 
                     WHERE members_id = ?";
            
            $result = $conn->prepare($query);
            $result->execute([
                $fname, 
                $lname, 
                $email, 
                $birthdate, 
                $gender,
                $rfid_code, 
                $valid_from, 
                $valid_to, 
                $actual_id
            ]);

            $_SESSION['update_success'] = true;
            header("Location: members.php");
            exit;
        }
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        $_SESSION['update_error'] = "Database error occurred. Please try again.";
        header("Location: members.php");
        exit;
    } catch (Exception $e) {
        error_log("Error: " . $e->getMessage());
        $_SESSION['update_error'] = $e->getMessage();
        header("Location: members.php");
        exit;
    }
}

function getInventoryItems() {
  global $conn;
  $query = "SELECT p.product_id, p.prodName, c.category, sc.subName, p.price, 
                   p.calculated_cost as cost, s.sizes, p.stock 
            FROM product p 
            JOIN category c ON p.category_id = c.category_id 
            JOIN subcat_tb sc ON p.subcat_id = sc.subcat_id 
            JOIN sizes s ON p.size_id = s.size_id 
            WHERE p.isDeleted = 0
            ORDER BY p.stock asc";
  $result = $conn->query($query);
  
  // Update all product stocks based on ingredient volumes
  updateAllProductStocksFromIngredients();
  
  return $result;
}

function getAllIngredients() {
  global $conn;
  $query = "SELECT * FROM vwingredient ORDER BY id DESC";
  $result = $conn->query($query);
  return $result;
}


function getProductIngredients($product_id) {
    global $conn;
    try {
        $query = "SELECT pi.*, i.name, iu.unit_name 
                 FROM product_ingredients pi
                 JOIN ingredients i ON pi.ingredient_id = i.id
                 JOIN ingredient_units iu ON i.unit = iu.id
                 WHERE pi.product_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$product_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $th) {
        error_log("Error getting product ingredients: " . $th->getMessage());
        return [];
    }
}

function updateStock($product_id, $quantity, $action, $reason = '') {
  global $conn;
  
  // Get current stock
  $query = "SELECT stock FROM product WHERE product_id = ?";
  $stmt = $conn->prepare($query);
  $stmt->execute([$product_id]);
  $current_stock = $stmt->fetchColumn();
  
  // Calculate new stock
  if ($action === 'add') {
      $new_stock = $current_stock + $quantity;
  } elseif ($action === 'subtract') {
      $new_stock = $current_stock - $quantity;
      if ($new_stock < 0) $new_stock = 0;
  } else {
      $new_stock = $quantity; // direct set
  }
  
  // Update stock
  $query = "UPDATE product SET stock = ? WHERE product_id = ?";
  $stmt = $conn->prepare($query);
  $result = $stmt->execute([$new_stock, $product_id]);
  
  // Log the inventory change
  if ($result) {
      logInventoryChange($product_id, $action, $quantity, $current_stock, $new_stock, $reason);
  }
  
  return $result;
}

function getAllIngredientsWithVolume() {
    global $conn;
    
    // Simplified query without volume calculations
    $query = "SELECT i.*, iu.unit_name 
              FROM ingredients i 
              JOIN ingredient_units iu ON i.unit = iu.id 
              ORDER BY i.id DESC";
    
    try {
        $result = $conn->query($query);
        return $result->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        error_log("Error in getAllIngredientsWithVolume: " . $e->getMessage());
        return [];
    }
}


function getIngredientTotalVolume($ingredient_id) {
    global $conn;
    
    try {
        $query = "SELECT total_volume 
                  FROM ingredients 
                  WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$ingredient_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['total_volume'] ?? 0;
        
    } catch (PDOException $e) {
        error_log("Error getting ingredient total volume: " . $e->getMessage());
        return 0;
    }
}

  function updateIngredientStock($ingredient_id, $quantity, $action, $reason = '') {
    global $conn;
    
    // Get current stock
    $query = "SELECT current_stock FROM ingredients WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$ingredient_id]);
    $current_stock = $stmt->fetchColumn();
    
    // Calculate new stock
    if ($action === 'add') {
        $new_stock = $current_stock + $quantity;
    } elseif ($action === 'subtract') {
        $new_stock = $current_stock - $quantity;
        if ($new_stock < 0) $new_stock = 0;
    } else {
        $new_stock = $quantity; // direct set
    }
    
    // Update stock
    $query = "UPDATE ingredients SET current_stock = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $result = $stmt->execute([$new_stock, $ingredient_id]);
    
    // Log the inventory change
    if ($result) {
        logIngredientChange($ingredient_id, $action, $quantity, $current_stock, $new_stock, $reason);
        
        // Update all products that use this ingredient
        $query = "SELECT DISTINCT product_id FROM product_ingredients WHERE ingredient_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$ingredient_id]);
        
        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
            updateProductStockFromIngredients($product['product_id']);
        }
    }
    
    return $result;
}

function logInventoryChange($product_id, $action, $quantity, $old_stock, $new_stock, $reason = '') {
  global $conn;
  $employee_id = $_SESSION['employee_id'];
  $query = "INSERT INTO inventory_logs (product_id, employee_id, action_type, quantity_change, previous_quantity, new_quantity, reason, log_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
  $stmt = $conn->prepare($query);
  $stmt->execute([$product_id, $employee_id, $action, $quantity, $old_stock, $new_stock, $reason]);
}

function logIngredientChange($ingredient_id, $action, $quantity, $old_stock, $new_stock, $reason = '') {
  global $conn;
  $employee_id = $_SESSION['employee_id'];
  $query = "INSERT INTO ingredient_logs (ingredient_id, employee_id, action, quantity, old_stock, new_stock, reason, log_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
  $stmt = $conn->prepare($query);
  $stmt->execute([$ingredient_id, $employee_id, $action, $quantity, $old_stock, $new_stock, $reason]);
}

function getInventoryLogs($filter = []) {
  global $conn;
  
  $whereClauses = [];
  $params = [];
  
  if (!empty($filter['product_id'])) {
      $whereClauses[] = "il.product_id = ?";
      $params[] = $filter['product_id'];
  }
  
  if (!empty($filter['date_from'])) {
      $whereClauses[] = "DATE(il.log_date) >= ?";
      $params[] = $filter['date_from'];
  }
  
  if (!empty($filter['date_to'])) {
      $whereClauses[] = "DATE(il.log_date) <= ?";
      $params[] = $filter['date_to'];
  }
  
  if (!empty($filter['action_type'])) {
      $whereClauses[] = "il.action = ?";
      $params[] = $filter['action_type'];
  }
  
  $whereSQL = '';
  if (!empty($whereClauses)) {
      $whereSQL = 'WHERE ' . implode(' AND ', $whereClauses);
  }
  
  $query = "SELECT il.*, p.prodName, CONCAT(e.fname,' ',e.lname) as employee_name 
            FROM inventory_logs il
            JOIN product p ON il.product_id = p.product_id
            JOIN employee e ON il.employee_id = e.employee_id
            $whereSQL
            ORDER BY il.log_date DESC
            LIMIT 100";
  $stmt = $conn->prepare($query);
  $stmt->execute($params);
  return $stmt;
}

function getLowStockItems($threshold = 10) {
  global $conn;
  $query = "SELECT p.product_id, p.prodName, p.stock, c.category, sc.subName, s.sizes 
            FROM product p
            JOIN category c ON p.category_id = c.category_id
            JOIN subcat_tb sc ON p.subcat_id = sc.subcat_id
            JOIN sizes s ON p.size_id = s.size_id
            WHERE p.stock <= ?
            ORDER BY p.stock ASC";
  $stmt = $conn->prepare($query);
  $stmt->execute([$threshold]);
  return $stmt;
}

function getLowStockIngredients($threshold = 10) {
  global $conn;
  $query = "SELECT * FROM ingredients WHERE current_stock <= ? ORDER BY current_stock ASC";
  $stmt = $conn->prepare($query);
  $stmt->execute([$threshold]);
  return $stmt;
}

// Supplier functions
function getAllSuppliers() {
  global $conn;
  $query = "SELECT * FROM suppliers ORDER BY name DESC";
  $result = $conn->query($query);
  return $result;
}

function getPurchaseOrders($filter = []) {
  global $conn;
  
  $query = "SELECT po.*, s.name as supplier_name, e.fname, e.lname 
            FROM purchase_orders po 
            JOIN suppliers s ON po.supplier_id = s.id 
            JOIN employee e ON po.created_by = e.employee_id 
            ORDER BY po.order_date DESC";
  
  $stmt = $conn->prepare($query);
  $stmt->execute();
  return $stmt;
}

function getPurchaseOrderItems($order_id) {
    global $conn;
    $query = "SELECT * FROM vwpurchase_order_items
              WHERE purchase_order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$order_id]);
    return $stmt;
}


function calculateProductCost($product_id, $sugarLevel = '100%') {
    global $conn;
    try {
        $sugarGrams = mapSugarLevelToGrams($sugarLevel);
        
        $query = "SELECT 
            SUM(pi.quantity * i.cost) as base_cost,
            (SELECT cost FROM ingredients WHERE name = 'Sugar' LIMIT 1) as sugar_cost_per_gram
            FROM product_ingredients pi 
            JOIN ingredients i ON pi.ingredient_id = i.id 
            WHERE pi.product_id = ? AND LOWER(i.name) != 'sugar'";
        
        $stmt = $conn->prepare($query);
        $stmt->execute([$product_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $baseCost = $result['base_cost'] ?? 0;
        $sugarCost = ($result['sugar_cost_per_gram'] ?? 0) * $sugarGrams;
        
        error_log("Product $product_id cost calculation - Base: $baseCost, Sugar: $sugarCost (Grams: $sugarGrams, Level: $sugarLevel)");
        
        return $baseCost + $sugarCost;
    } catch (PDOException $th) {
        error_log("Error calculating product cost: " . $th->getMessage());
        return 0;
    }
}

function updateProductCost($product_id) {
  global $conn;
  try {
      $cost = calculateProductCost($product_id);
      
      $query = "UPDATE product SET calculated_cost = ? WHERE product_id = ?";
      $stmt = $conn->prepare($query);
      return $stmt->execute([$cost, $product_id]);
  } catch (PDOException $th) {
      error_log("Error updating product cost: " . $th->getMessage());
      return false;
  }
}

function getProductStockFromIngredients($product_id) {
  global $conn;
  
  $query = "SELECT pi.ingredient_id, pi.quantity as required_quantity, 
                   COALESCE(SUM(poi.total_volume), 0) as available_volume
            FROM product_ingredients pi 
            LEFT JOIN purchase_order_items poi ON pi.ingredient_id = poi.ingredient_id AND poi.received_quantity > 0
            WHERE pi.product_id = ?
            GROUP BY pi.ingredient_id, pi.quantity";
  
  $stmt = $conn->prepare($query);
  $stmt->execute([$product_id]);
  $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
  if (empty($ingredients)) {
      return 0;
  }
  
  $max_quantity = PHP_INT_MAX;
  
  foreach ($ingredients as $ingredient) {
      $required = $ingredient['required_quantity'];
      $available = $ingredient['available_volume'];
      
      if ($required > 0) {
          $possible_quantity = floor($available / $required);
          $max_quantity = min($max_quantity, $possible_quantity);
      }
  }
  
  return ($max_quantity == PHP_INT_MAX) ? 0 : $max_quantity;
}

function updateAllProductStocksFromIngredients() {
  global $conn;
  
  $query = "SELECT product_id FROM product WHERE isActive = 1 AND isDeleted = 0";
  $stmt = $conn->prepare($query);
  $stmt->execute();
  
  while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $stock = getProductStockFromIngredients($product['product_id']);
      
      $updateQuery = "UPDATE product SET stock = ? WHERE product_id = ?";
      $updateStmt = $conn->prepare($updateQuery);
      $updateStmt->execute([$stock, $product['product_id']]);
  }
}


function addProductIngredient($product_id, $ingredient_id, $quantity) {
    global $conn;
    try {
        // First check if the ingredient already exists for this product
        $checkQuery = "SELECT id FROM product_ingredients 
                      WHERE product_id = ? AND ingredient_id = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$product_id, $ingredient_id]);
        
        if ($checkStmt->rowCount() > 0) {
            return ["success" => false, "message" => "Ingredient already added to this product"];
        }
        
        // Insert the ingredient
        $query = "INSERT INTO product_ingredients (product_id, ingredient_id, quantity) 
                 VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $result = $stmt->execute([$product_id, $ingredient_id, $quantity]);
        
        if ($result) {
            return ["success" => true, "message" => "Ingredient added successfully"];
        }
        
        return ["success" => false, "message" => "Failed to add ingredient"];
    } catch (PDOException $th) {
        error_log("Error adding product ingredient: " . $th->getMessage());
        return ["success" => false, "message" => "Database error: " . $th->getMessage()];
    }
}

function removeProductIngredient($id) {
  global $conn;
  try {
      // Get product_id before deleting
      $query = "SELECT product_id FROM product_ingredients WHERE id = ?";
      $stmt = $conn->prepare($query);
      $stmt->execute([$id]);
      $ingredient = $stmt->fetch(PDO::FETCH_ASSOC);
      
      $query = "DELETE FROM product_ingredients WHERE id = ?";
      $stmt = $conn->prepare($query);
      $result = $stmt->execute([$id]);
      
      if ($result && isset($ingredient['product_id'])) {
          updateProductCost($ingredient['product_id']);
          return ["success" => true, "message" => "Ingredient removed successfully"];
      }
      
      return ["success" => false, "message" => "Failed to remove ingredient"];
  } catch (PDOException $th) {
      error_log("Error removing product ingredient: " . $th->getMessage());
      return ["success" => false, "message" => "Database error: " . $th->getMessage()];
  }
}

function updateProductStockFromIngredients($product_id) {
  global $conn;
  
  $stock = getProductStockFromIngredients($product_id);
  
  $query = "UPDATE product SET stock = ? WHERE product_id = ?";
  $stmt = $conn->prepare($query);
  return $stmt->execute([$stock, $product_id]);
}

function getAllUnits() {
  global $conn;
  $query = "SELECT * FROM ingredient_units ORDER BY id desc";
  $stmt = $conn->prepare($query);
  $stmt->execute();
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getIngredientLogs($filter = []) {
    global $conn;
    
    $sql = "SELECT * FROM vwingredientlogs WHERE 1=1";
    
    $params = [];
    
    // Apply filters
    if (!empty($filter['ingredient_id'])) {
        $sql .= " AND id = ?"; // Note: This uses the ingredient ID from the view
        $params[] = $filter['ingredient_id'];
    }
    
    if (!empty($filter['action'])) {
        $sql .= " AND action = ?";
        $params[] = $filter['action'];
    }
    
    if (!empty($filter['date_from'])) {
        $sql .= " AND DATE(log_date) >= ?";
        $params[] = $filter['date_from'];
    }
    
    if (!empty($filter['date_to'])) {
        $sql .= " AND DATE(log_date) <= ?";
        $params[] = $filter['date_to'];
    }
    
    $sql .= " ORDER BY log_date DESC";
    
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Error getting ingredient logs: " . $e->getMessage());
        return false;
    }
}

function getPurchaseOrderDetails($order_id) {
  global $conn;
  
  $query = "SELECT po.*, s.name as supplier_name, e.fname, e.lname 
            FROM purchase_orders po 
            JOIN suppliers s ON po.supplier_id = s.id 
            JOIN employee e ON po.created_by = e.employee_id 
            WHERE po.id = ?";
  
  $stmt = $conn->prepare($query);
  $stmt->execute([$order_id]);
  
  return $stmt->fetch();
}

function updateTaxRate($new_tax_rate) {
    global $conn;
    try {
        // Get current tax rate first
        $current_query = "SELECT tax_rate FROM vat WHERE vat_id = 1";
        $current_stmt = $conn->prepare($current_query);
        $current_stmt->execute();
        $current_rate = $current_stmt->fetchColumn();
        
        // Validate the tax rate (should be a decimal between 0 and 100)
        $tax_rate = floatval($new_tax_rate);
        if ($tax_rate < 0 || $tax_rate > 100) {
            throw new Exception("Tax rate must be between 0 and 100");
        }
        
        $query = "UPDATE vat SET tax_rate = ? WHERE vat_id = 1";
        $result = $conn->prepare($query);
        $result->execute([$tax_rate]);
        
        // Log the change
        if ($result->rowCount() > 0) {
            logTaxRateChange($current_rate, $tax_rate, $_SESSION['employee_id']);
        }
        
        return [
            'success' => true,
            'message' => 'Tax rate updated successfully'
        ];
    } catch (PDOException $th) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $th->getMessage()
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

function updateAccountSettings($employee_id, $data) {
    global $conn;
    try {
        // Validate inputs
        $fname = ucfirst(removeSpecialChars(trim($data['fname'])));
        $lname = ucfirst(removeSpecialChars(trim($data['lname'])));
        $username = trim($data['txtUsername']);
        
        if (empty($fname) || empty($lname) || empty($username)) {
            throw new Exception("All fields are required");
        }
        
        // Check if username already exists (excluding current user)
        $checkUsername = $conn->prepare("SELECT employee_id FROM employee WHERE user_name = ? AND employee_id != ?");
        $checkUsername->execute([$username, $employee_id]);
        if ($checkUsername->rowCount() > 0) {
            throw new Exception("Username already exists");
        }
        
        // Handle image upload
        $image_path = null;
        if (!empty($_FILES['employee_image']['name'])) {
            $uploadDir = "uploads/employees/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['employee_image']['name']);
            $targetFilePath = $uploadDir . $fileName;
            
            // Check if image file is an actual image
            $check = getimagesize($_FILES['employee_image']['tmp_name']);
            if ($check === false) {
                throw new Exception("File is not an image");
            }
            
            // Check file size (5MB limit)
            if ($_FILES['employee_image']['size'] > 5000000) {
                throw new Exception("File is too large. Maximum size is 5MB");
            }
            
            // Allow certain file formats
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
            if (!in_array($imageFileType, $allowedTypes)) {
                throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed");
            }
            
            if (move_uploaded_file($_FILES['employee_image']['tmp_name'], $targetFilePath)) {
                $image_path = $fileName;
                
                // Update session image path if current user is updating their own profile
                if ($employee_id == ($_SESSION['employee_id'] ?? 0)) {
                    $_SESSION['image_path'] = $fileName;
                }
            } else {
                throw new Exception("Sorry, there was an error uploading your file");
            }
        }
        
        // Build update query based on whether image is being updated
        if ($image_path) {
            $query = "UPDATE employee SET fname = ?, lname = ?, user_name = ?, image_path = ? WHERE employee_id = ?";
            $params = [$fname, $lname, $username, $image_path, $employee_id];
        } else {
            $query = "UPDATE employee SET fname = ?, lname = ?, user_name = ? WHERE employee_id = ?";
            $params = [$fname, $lname, $username, $employee_id];
        }
        
        $stmt = $conn->prepare($query);
        $result = $stmt->execute($params);
        
        if ($result) {
            // Update session name if current user is updating their own profile
            if ($employee_id == ($_SESSION['employee_id'] ?? 0)) {
                $_SESSION['name'] = $fname . ' ' . $lname;
            }
            
            return [
                'success' => true,
                'message' => 'Account information updated successfully'
            ];
        } else {
            throw new Exception("Failed to update account information");
        }
        
    } catch (PDOException $e) {
        error_log("Database Error in updateAccountSettings: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

function updatePassword($current_password, $new_password, $confirm_password) {
    global $conn;
    try {
        // Validate inputs
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            throw new Exception("All password fields are required");
        }
        
        // Check if new password matches confirmation
        if ($new_password !== $confirm_password) {
            throw new Exception("New password and confirm password do not match");
        }
        
        // Check password strength (optional)
        if (strlen($new_password) < 6) {
            throw new Exception("New password must be at least 6 characters long");
        }
        
        $employee_id = $_SESSION['employee_id'];
        
        // Get current password from database
        $query = "SELECT pass_word FROM employee WHERE employee_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$employee_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            throw new Exception("Employee not found");
        }
        
        $current_hashed_password = $result['pass_word'];
        
        // Verify current password (using SHA1 as shown in your database)
        $hashed_current_password = sha1($current_password);
        
        if ($hashed_current_password !== $current_hashed_password) {
            throw new Exception("Current password is incorrect");
        }
        
        // Hash new password
        $hashed_new_password = sha1($new_password);
        
        // Update password in database
        $update_query = "UPDATE employee SET pass_word = ? WHERE employee_id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_result = $update_stmt->execute([$hashed_new_password, $employee_id]);
        
        if ($update_result) {
            return [
                'success' => true,
                'message' => 'Password updated successfully'
            ];
        } else {
            throw new Exception("Failed to update password");
        }
        
    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

function membershipPrice(){
  global $conn;
  try {
    $query = "SELECT * FROM memberprice";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error: ".$th->getMessage();
  }
}
function membershipDiscount(){
  global $conn;
  try {
    $query = "SELECT * FROM memberdiscount";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error: ".$th->getMessage();
  }
}

function updateMembershipPrice($new_price) {
    global $conn;
    try {
        $query = "UPDATE memberprice SET price = ? WHERE price_id = 1";
        $result = $conn->prepare($query);
        $result->execute([$new_price]);
        
        // Check if update was successful
        if ($result->rowCount() > 0) {
            return [
                'success' => true,
                'message' => 'Membership price updated successfully'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'No rows affected. Price may be the same or record not found.'
            ];
        }
    } catch (PDOException $th) {
        error_log("Error updating membership price: " . $th->getMessage());
        return [
            'success' => false,
            'message' => 'Database error: ' . $th->getMessage()
        ];
    }
}

function updateMembershipDiscount($new_discount) {
    global $conn;
    try {
        $query = "UPDATE memberdiscount SET discount = ? WHERE discount_id = 1";
        $result = $conn->prepare($query);
        $result->execute([$new_discount]);
        
        // Check if update was successful
        if ($result->rowCount() > 0) {
            return [
                'success' => true,
                'message' => 'Membership discount updated successfully'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'No rows affected. Discount may be the same or record not found.'
            ];
        }
    } catch (PDOException $th) {
        error_log("Error updating membership discount: " . $th->getMessage());
        return [
            'success' => false,
            'message' => 'Database error: ' . $th->getMessage()
        ];
    }
}

function membershipRenew(){
  global $conn;

  try {
    $query = "SELECT * FROM mem_renew";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error: ".$th->getMessage();
  }
}

function updateMembershipRenewPrice($new_price) {
    global $conn;
    try {
        $query = "UPDATE mem_renew SET price = ? WHERE id = 1";
        $result = $conn->prepare($query);
        $result->execute([$new_price]);
        
        // Check if update was successful
        if ($result->rowCount() > 0) {
            return [
                'success' => true,
                'message' => 'Membership renewal price updated successfully'
            ];
        }
    } catch (PDOException $th) {
        error_log("Error updating membership renewal price: " . $th->getMessage());
        return [
            'success' => false,
            'message' => 'Database error: ' . $th->getMessage()
        ];
    }
}

function receivePurchaseOrderItems($order_id, $received_quantities) {
    global $conn;
    
    try {
        $conn->beginTransaction();
        
        // Get order items with bundle information
        $query = "SELECT poi.*, i.name as ingredient_name, i.current_stock, i.total_volume, i.unit, 
                         poi.is_bundle_item, poi.bundle_size
                  FROM purchase_order_items poi 
                  JOIN ingredients i ON poi.ingredient_id = i.id 
                  WHERE poi.purchase_order_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$order_id]);
        $items = $stmt->fetchAll();
        
        $all_items_received = true;
        $total_received = 0;
        
        foreach ($items as $item) {
            $item_id = $item['id'];
            $received_qty = isset($received_quantities[$item_id]) ? floatval($received_quantities[$item_id]) : 0;
            
            if ($received_qty > 0) {
                // Calculate how much to add to stock and volume
                if ($item['is_bundle_item']) {
                    // For bundle items, multiply received bundles by bundle size to get total pieces
                    $stock_to_add = $received_qty * $item['bundle_size'];
                    $volume_to_add = $received_qty * $item['bundle_size']; // Volume equals pieces for bundle items
                } else {
                    // For regular items, use the received quantity and volume_per_unit
                    $stock_to_add = $received_qty;
                    $volume_to_add = $received_qty * $item['volume_per_unit'];
                }
                
                // Update received quantity in purchase order items
                $new_received_qty = $item['received_quantity'] + $received_qty;
                $update_query = "UPDATE purchase_order_items 
                                SET received_quantity = ?, received_date = NOW() 
                                WHERE id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->execute([$new_received_qty, $item_id]);
                
                // Update ingredient stock AND total_volume
                $new_stock = $item['current_stock'] + $stock_to_add;
                $new_total_volume = $item['total_volume'] + $volume_to_add;
                
                $stock_query = "UPDATE ingredients SET current_stock = ?, total_volume = ? WHERE id = ?";
                $stock_stmt = $conn->prepare($stock_query);
                $stock_stmt->execute([$new_stock, $new_total_volume, $item['ingredient_id']]);
                
                // Log the stock change
                $log_query = "INSERT INTO ingredient_logs 
                             (ingredient_id, employee_id, action, quantity, old_stock, new_stock, reason) 
                             VALUES (?, ?, 'add', ?, ?, ?, ?)";
                $log_stmt = $conn->prepare($log_query);
                $log_stmt->execute([
                    $item['ingredient_id'],
                    $_SESSION['employee_id'],
                    $stock_to_add,
                    $item['current_stock'],
                    $new_stock,
                    "Received from Purchase Order PO-" . str_pad($order_id, 4, '0', STR_PAD_LEFT)
                ]);
                
                $total_received += $received_qty;
            }
            
            // Check if all items are fully received
            if ($new_received_qty < $item['quantity']) {
                $all_items_received = false;
            }
        }
        
        // Update purchase order status
        $status = $all_items_received ? 'received' : 'ordered';
        $status_query = "UPDATE purchase_orders SET status = ? WHERE id = ?";
        $status_stmt = $conn->prepare($status_query);
        $status_stmt->execute([$status, $order_id]);
        
        $conn->commit();
        
        return [
            'success' => true,
            'message' => "Successfully received $total_received items. Order status updated to '$status'."
        ];
        
    } catch (Exception $e) {
        $conn->rollBack();
        return [
            'success' => false,
            'message' => "Error receiving order: " . $e->getMessage()
        ];
    }
}

function showDiscount(){
  global $conn;
  try {
    $query = "SELECT discount_id, disc_name, discount, 
    status FROM vwdiscount WHERE isActive = 1 ORDER BY discount_id DESC";
    $result = $conn->prepare($query);
    $result->execute();
    return $result;
  } catch (PDOException $th) {
    echo "Error: ".$th->getMessage();
  }
}

// Add this function to calculate product cost and stock based on ingredients
function updateProductStockAndCost($product_id) {
    global $conn;
    
    try {
        // Calculate product cost from ingredients
        $cost = calculateProductCost($product_id);
        
        // Calculate maximum producible quantity based on ingredient availability
        $max_quantity = getProductStockFromIngredients($product_id);
        
        // Update product with calculated cost and stock
        $query = "UPDATE product SET calculated_cost = ?, stock = ? WHERE product_id = ?";
        $stmt = $conn->prepare($query);
        $result = $stmt->execute([$cost, $max_quantity, $product_id]);
        
        return $result;
    } catch (PDOException $th) {
        error_log("Error updating product stock and cost: " . $th->getMessage());
        return false;
    }
}

// Function to check if product can be made (enough ingredients)
function canMakeProduct($product_id, $quantity = 1) {
    global $conn;
    
    $query = "SELECT pi.ingredient_id, pi.quantity as required, i.total_volume as available
              FROM product_ingredients pi
              JOIN ingredients i ON pi.ingredient_id = i.id
              WHERE pi.product_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$product_id]);
    $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($ingredients as $ingredient) {
        $required = $ingredient['required'] * $quantity;
        if ($ingredient['available'] < $required) {
            return [
                'can_make' => false,
                'missing_ingredient' => $ingredient['ingredient_id'],
                'required' => $required,
                'available' => $ingredient['available']
            ];
        }
    }
    
    return ['can_make' => true];
}

function consumeIngredientsForProduct($product_id, $quantity, $sugarLevel = '100%') {
    global $conn;
    
    try {
        error_log("=== STARTING INGREDIENT CONSUMPTION ===");
        error_log("Product ID: $product_id, Quantity: $quantity, Sugar Level: $sugarLevel");
        
        // Get ALL ingredients for this product
        $query = "SELECT pi.*, i.name, i.total_volume, i.unit, i.id as ingredient_id
                  FROM product_ingredients pi 
                  JOIN ingredients i ON pi.ingredient_id = i.id 
                  WHERE pi.product_id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->execute([$product_id]);
        $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($ingredients)) {
            error_log("No ingredients found for product ID: $product_id");
            return true; // No ingredients to consume
        }
        
        // Map sugar level to grams
        $sugarGrams = mapSugarLevelToGrams($sugarLevel);
        error_log("Sugar Level: $sugarLevel = $sugarGrams grams per item");
        
        foreach ($ingredients as $ingredient) {
            $ingredient_name = strtolower(trim($ingredient['name']));
            $amount_to_consume = 0;
            
            // Check if this is sugar
            if ($ingredient_name === 'sugar') {
                // Use sugar grams based on sugar level
                $amount_to_consume = $sugarGrams * $quantity;
                error_log("SUGAR DETECTED: Consuming $amount_to_consume grams ({$sugarGrams}g x $quantity)");
            } else {
                // Use normal quantity for other ingredients
                $amount_to_consume = $ingredient['quantity'] * $quantity;
                error_log("{$ingredient['name']}: Consuming $amount_to_consume ({$ingredient['quantity']} x $quantity)");
            }
            
            if ($amount_to_consume <= 0) {
                error_log("Skipping {$ingredient['name']} - zero consumption");
                continue;
            }
            
            // Check if sufficient stock exists
            $current_stock = $ingredient['total_volume'];
            if ($current_stock < $amount_to_consume) {
                throw new Exception("Insufficient stock for {$ingredient['name']}. Available: $current_stock, Required: $amount_to_consume");
            }
            
            // Update ingredient stock
            $updateQuery = "UPDATE ingredients SET total_volume = total_volume - ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            if (!$updateStmt->execute([$amount_to_consume, $ingredient['ingredient_id']])) {
                throw new Exception("Failed to update stock for {$ingredient['name']}");
            }
            
            // Log the consumption
            logIngredientChange(
                $ingredient['ingredient_id'],
                'subtract',
                $amount_to_consume,
                $current_stock,
                $current_stock - $amount_to_consume,
                "Consumed for product sale (Product ID: $product_id, Qty: $quantity, Sugar: $sugarLevel)"
            );
            
            error_log("Successfully consumed $amount_to_consume of {$ingredient['name']}");
        }
        
        // Update product stock
        updateProductStockFromIngredients($product_id);
        
        error_log("=== COMPLETED INGREDIENT CONSUMPTION ===");
        return true;
        
    } catch (Exception $e) {
        error_log("ERROR in consumeIngredientsForProduct: " . $e->getMessage());
        throw $e;
    }
}

function updateUserActivity($employee_id) {
    global $conn;
    try {
        // Check if employee exists and is active
        $checkEmployee = $conn->prepare("SELECT employee_id FROM employee WHERE employee_id = ? AND isActive = 1 AND isDeleted = 0");
        $checkEmployee->execute([$employee_id]);
        
        if ($checkEmployee->rowCount() === 0) {
            // Employee is inactive or deleted, remove their sessions
            removeUserSessions($employee_id);
            return false;
        }
        
        $session_id = session_id();
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        $query = "INSERT INTO user_sessions (session_id, employee_id, ip_address, user_agent, last_activity) 
                  VALUES (?, ?, ?, ?, NOW()) 
                  ON DUPLICATE KEY UPDATE 
                  last_activity = NOW(), 
                  ip_address = VALUES(ip_address),
                  user_agent = VALUES(user_agent)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$session_id, $employee_id, $ip_address, $user_agent]);
        return true;
    } catch (PDOException $th) {
        error_log("Error updating user activity: " . $th->getMessage());
        return false;
    }
}


function debugProductIngredients($product_id) {
    global $conn;
    
    $query = "SELECT pi.*, i.name, i.unit 
              FROM product_ingredients pi 
              JOIN ingredients i ON pi.ingredient_id = i.id 
              WHERE pi.product_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$product_id]);
    $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    error_log("DEBUG - Product $product_id ingredients:");
    foreach ($ingredients as $ingredient) {
        error_log(" - {$ingredient['name']} (ID: {$ingredient['ingredient_id']}), Quantity: {$ingredient['quantity']}, Unit: {$ingredient['unit']}");
    }
    
    return $ingredients;
}


function mapSugarLevelToGrams(string $sugarLevel): float {
    // The UI sends exactly these strings
    $map = [
        '0%'  => 0,
        '25%' => 5,
        '50%' => 10,
        '75%' => 30,
        '100%'=> 40,
    ];
    return $map[$sugarLevel] ?? 40;   // default = 100%
}


function cleanExpiredSessions() {
    global $conn;
    try {
        $timeout = 15 * 60; // 15 minutes in seconds
        $expiryTime = date('Y-m-d H:i:s', time() - $timeout);
        
        $query = "DELETE FROM user_sessions WHERE last_activity < ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$expiryTime]);
        
        return $stmt->rowCount();
    } catch (PDOException $th) {
        error_log("Error cleaning expired sessions: " . $th->getMessage());
        return 0;
    }
}

function removeUserSessions($employee_id) {
    global $conn;
    try {
        $query = "DELETE FROM user_sessions WHERE employee_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$employee_id]);
        return $stmt->rowCount();
    } catch (PDOException $th) {
        error_log("Error removing user sessions: " . $th->getMessage());
        return 0;
    }
}

function autoTrackUserActivity() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($_SESSION['employee_id'])) {
        updateUserActivity($_SESSION['employee_id']);
    }
}

// Call this function automatically
autoTrackUserActivity();

?>