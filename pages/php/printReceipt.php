<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors to users
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/print_errors.log');

// Log the request for debugging
file_put_contents(__DIR__ . '/print_debug.log', "Print request received: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Check if vendor directory exists
$vendorPath = __DIR__ . '/vendor/autoload.php';
if (!file_exists($vendorPath)) {
    file_put_contents(__DIR__ . '/print_errors.log', "Vendor autoload not found at: " . $vendorPath . "\n", FILE_APPEND);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false, 
        'message' => 'Vendor autoload not found'
    ]);
    http_response_code(500);
    exit;
}

require_once $vendorPath;

use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class ReceiptPrinter {
    private $printer;
    
    public function __construct($printerConfig) {
        try {
            file_put_contents(__DIR__ . '/print_debug.log', "Initializing printer with config: " . print_r($printerConfig, true) . "\n", FILE_APPEND);
            
            // Choose connector based on configuration
            if (isset($printerConfig['network'])) {
                $connector = new NetworkPrintConnector(
                    $printerConfig['network']['ip'], 
                    $printerConfig['network']['port'] ?? 9100
                );
                file_put_contents(__DIR__ . '/print_debug.log', "Using network printer: " . $printerConfig['network']['ip'] . ":" . ($printerConfig['network']['port'] ?? 9100) . "\n", FILE_APPEND);
            } elseif (isset($printerConfig['windows_share'])) {
                $connector = new WindowsPrintConnector($printerConfig['windows_share']);
                file_put_contents(__DIR__ . '/print_debug.log', "Using Windows share: " . $printerConfig['windows_share'] . "\n", FILE_APPEND);
            } else {
                // Default to file (USB/LPT) - output to browser for testing
                $path = $printerConfig['path'] ?? "php://stdout";
                $connector = new FilePrintConnector($path);
                file_put_contents(__DIR__ . '/print_debug.log', "Using file connector: " . $path . "\n", FILE_APPEND);
            }
            
            $this->printer = new Printer($connector);
            file_put_contents(__DIR__ . '/print_debug.log', "Printer initialized successfully\n", FILE_APPEND);
            
        } catch (Exception $e) {
            file_put_contents(__DIR__ . '/print_errors.log', "Printer connection failed: " . $e->getMessage() . "\n", FILE_APPEND);
            throw new Exception("Failed to connect to printer: " . $e->getMessage());
        }
    }
    
    // Helper function to break long text into multiple lines
    private function breakTextIntoLines($text, $maxLength = 18) {
        $lines = [];
        $words = explode(' ', $text);
        $currentLine = '';
        
        foreach ($words as $word) {
            // If adding the next word would exceed the max length, start a new line
            if (strlen($currentLine . ' ' . $word) <= $maxLength || empty($currentLine)) {
                if (!empty($currentLine)) {
                    $currentLine .= ' ' . $word;
                } else {
                    $currentLine = $word;
                }
            } else {
                $lines[] = $currentLine;
                $currentLine = $word;
            }
        }
        
        if (!empty($currentLine)) {
            $lines[] = $currentLine;
        }
        
        return $lines;
    }
    
    public function printTransactionReceipt($orderData) {
        try {
            file_put_contents(__DIR__ . '/print_debug.log', "Starting receipt printing for order: " . ($orderData['transactionID'] ?? 'Unknown') . "\n", FILE_APPEND);
            
            $printer = $this->printer;
            
            // Printer initialization with thermal printer settings
            $printer->initialize();
            
            // Set thermal printer specific settings
            $printer->setPrintWidth(390); // Typical thermal printer width in dots (58mm)
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            
            // Header with proper thermal printer formatting
            $printer->selectPrintMode(Printer::MODE_DOUBLE_HEIGHT | Printer::MODE_DOUBLE_WIDTH);
            $printer->text("Spot777 Cafe\n");
            $printer->selectPrintMode(); // Reset to normal
            $printer->feed(2);
            $printer->setTextSize(1, 1);
            $printer->text("Order Receipt\n");
            $printer->text("Quirino Hwy, Novaliches, Quezon City, 1123 Metro Manila, Novaplaza Mall level 3 Food Court\n");
            $printer->feed();
            
            // Transaction details - left aligned
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Transaction #: " . ($orderData['dbData']['transactionID'] ?? $orderData['transactionID'] ?? 'N/A') . "\n");
            $printer->text("Date: " . ($orderData['dateTime'] ?? date('Y-m-d H:i:s')) . "\n");
            $printer->text("Order Type: " . ucfirst($orderData['dbData']['orderType'] ?? $orderData['orderType'] ?? 'dine in') . "\n");
            $printer->text("Crew: " . ($orderData['crewName'] ?? 'Unknown') . "\n");
            
            if (!empty($orderData['dbData']['customerName'])) {
                $printer->text("Customer: " . $orderData['dbData']['customerName'] . "\n");
            } elseif (!empty($orderData['customerName'])) {
                $printer->text("Customer: " . $orderData['customerName'] . "\n");
            }
            
            if (!empty($orderData['dbData']['membership'])) {
                $printer->text("Member: " . $orderData['dbData']['membership']['name'] . "\n");
            } elseif (!empty($orderData['membership'])) {
                $printer->text("Member: " . $orderData['membership']['name'] . "\n");
            }
            
            $discountType = $orderData['dbData']['discountType'] ?? $orderData['discountType'] ?? '';
            $isPwdSeniorDiscount = !empty($discountType) && ($discountType === 'pwd' || $discountType === 'senior');
            
            // if ($isPwdSeniorDiscount) {
            //     $printer->setEmphasis(true);
            //     $printer->text(strtoupper($discountType) . " - VAT EXEMPT TRANSACTION\n");
            //     $printer->setEmphasis(false);
            // }
            
            $printer->feed();
            
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setEmphasis(true);
            $printer->text(str_repeat("-", 32) . "\n");
            $printer->text(str_pad("Qty", 4) . str_pad("Item", 12) . str_pad("Price", 8) . str_pad("Total", 10) . "\n");
            $printer->text(str_repeat("-", 32) . "\n");
            $printer->setEmphasis(false);
            
            $items = $orderData['dbData']['order'] ?? $orderData['items'] ?? [];
            
            // NEW: Calculate VAT-exempt amount for ALL discounted items in PWD/Senior transactions
            $vatExemptAmount = 0;
            $discountedItemsTotal = 0;
            $discountedItemsCount = 0;
            
            foreach ($items as $item) {
                $itemName = $item['product_name'] ?? 'Unknown Item';
                
                // Remove sugar level percentages from product name
                $itemName = preg_replace('/\s*\(\d+%\)/', '', $itemName);
                
                $quantity = $item['quantity'] ?? 1;
                $price = $item['price'] ?? 0;
                $total = $price * $quantity;
                
                // Check if this item is discounted in a PWD/Senior transaction
                $isDiscounted = !empty($item['discounted']);
                
                // Calculate net value for ALL discounted items in PWD/Senior transactions
                if ($isPwdSeniorDiscount && $isDiscounted) {
                    $discountAmount = $item['discount_amount'] ?? 0;
                    $netValue = $total - $discountAmount;
                    $vatExemptAmount += $netValue;
                    $discountedItemsTotal += $total;
                    $discountedItemsCount++;
                }
                
                // Break long item names into multiple lines instead of trimming
                $itemLines = $this->breakTextIntoLines($itemName, 10);
                
                // Print first line with quantity, price, and total
                $firstLine = str_pad($quantity, 4) . 
                        str_pad($itemLines[0], 12) . 
                        str_pad(number_format($price, 2), 8) .
                        str_pad(number_format($total, 2), 10);
                $printer->text($firstLine . "\n");
                
                // Print additional lines for long item names (indented)
                for ($i = 1; $i < count($itemLines); $i++) {
                    $printer->text(str_pad("", 4) . $itemLines[$i] . "\n");
                }
                
                // Show discount if applicable
                // if (!empty($item['discounted'])) {
                //     $discountText = ($discountType === 'membership') ? '7% OFF' : '20% OFF';
                //     $vatText = $isPwdSeniorDiscount ? ' VAT EXEMPT' : '';
                //     $printer->text(str_pad("", 4) . $discountText . $vatText . "\n");
                // }
            }
            
            $printer->text(str_repeat("-", 32) . "\n");
            
            // Totals - right aligned
            $printer->setJustification(Printer::JUSTIFY_RIGHT);
            
            $paymentDetails = $orderData['dbData']['paymentDetails'] ?? $orderData['paymentDetails'] ?? [];
            $printer->text("TOTAL AMOUNT: " . number_format($orderData['dbData']['total'] ?? $orderData['total'] ?? 0, 2) . "\n");
            
            foreach ($paymentDetails as $payment) {
                // Try multiple possible field names for payment method
                $paymentMethod = $payment['method'] ?? $payment['payment_method'] ?? 'unknown';
                $paymentAmount = $payment['amount'] ?? 0;
                $reference = $payment['reference'] ?? $payment['reference_number'] ?? '';
                $change = $payment['change'] ?? $payment['change_amount'] ?? 0;
                
                $printer->text(ucfirst($paymentMethod) . ": " . number_format($paymentAmount, 2) . "\n");
                
                if (!empty($reference)) {
                    $printer->text("  Reference: " . $reference . "\n");
                }
                if ($change > 0) {
                    $printer->text("  Change: " . number_format($change, 2) . "\n");
                }
            }
            $printer->feed();
            // NEW: Display VAT-exempt amount for ALL discounted items in PWD/Senior transactions
                $printer->text("VAT-Exempt Amount: " . number_format($vatExemptAmount, 2) . "\n");
                // $printer->text("Discounted Items: " . $discountedItemsCount . "\n");
            
            $discountAmount = $orderData['dbData']['discountAmount'] ?? $orderData['discountAmount'] ?? 0;
            if ($discountAmount > 0) {
                $discountTypeText = '';
                if ($discountType === 'pwd') {
                    $discountTypeText = 'PWD (20%)';
                } elseif ($discountType === 'senior') {
                    $discountTypeText = 'Senior (20%)';
                } elseif ($discountType === 'membership') {
                    $discountTypeText = 'Membership (7%)';
                }
                
                $printer->text("Discount: " . number_format($discountAmount, 2) . "\n");
            }
            
            $vatAmount = $orderData['vat'] ?? $orderData['dbData']['vat'] ?? $orderData['tax'] ?? 0;
            
            // Only show VAT if it's not a PWD/Senior transaction or if there are non-discounted items
            $printer->text("VAT (12%): " . number_format($vatAmount, 2) . "\n");
           
            
            $printer->setEmphasis(true);
            $printer->setEmphasis(false);
            $printer->feed();
            
            // Footer - centered with Bible verse matching the modal
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("But the Lord is with me like a mighty warrior; so my persecutors will stumble and not prevail. They will fail and be thoroughly disgraced; their dishonor will never be forgotten.\n");
            $printer->text("Jeremiah 20:11\n");
            $printer->feed();
            $printer->text("Thank you for your order!\n");
            $printer->text("Please come again\n");
            $printer->feed(1);
            
            // Cut paper
            $printer->cut();
            
            file_put_contents(__DIR__ . '/print_debug.log', "Receipt printed successfully. PWD/Senior: " . ($isPwdSeniorDiscount ? 'Yes' : 'No') . ", VAT-Exempt Amount: " . $vatExemptAmount . ", Discounted Items: " . $discountedItemsCount . "\n", FILE_APPEND);
            return true;
            
        } catch (Exception $e) {
            file_put_contents(__DIR__ . '/print_errors.log', "Printing failed: " . $e->getMessage() . "\n", FILE_APPEND);
            throw new Exception("Printing failed: " . $e->getMessage());
        }
    }
    
    public function __destruct() {
        if ($this->printer) {
            try {
                $this->printer->close();
            } catch (Exception $e) {
                file_put_contents(__DIR__ . '/print_errors.log', "Error closing printer: " . $e->getMessage() . "\n", FILE_APPEND);
            }
        }
    }
}

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Get the raw POST data
    $input = file_get_contents('php://input');
    file_put_contents(__DIR__ . '/print_debug.log', "Raw input received: " . substr($input, 0, 1000) . "\n", FILE_APPEND);
    
    if (empty($input)) {
        throw new Exception("No receipt data provided");
    }
    
    // Decode the JSON data
    $receiptData = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON data: " . json_last_error_msg());
    }
    
    if (!$receiptData) {
        throw new Exception("No receipt data provided or invalid format");
    }
    
    // Printer configuration - UPDATE THESE SETTINGS FOR YOUR THERMAL PRINTER
    $printerConfig = [
        // 'path' => __DIR__ . '/test_receipt.txt'
        'windows_share' => 'POS-58-Series',
        // 'path' => 'USB001'
        // Alternative configurations (comment out the one you're not using):
        // 'windows_share' => 'POS-58-Series', // For Windows shared printers
        // 'path' => '/dev/usb/lp0', // For USB printers on Linux
    ];

    // Use the appropriate configuration based on your setup
    // For testing, you can use file output first:
    // $testConfig = [
    //     'path' => __DIR__ . '/test_receipt.txt' // Test with file output first
    // ];
    
    $printer = new ReceiptPrinter($printerConfig);
    $result = $printer->printTransactionReceipt($receiptData);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Receipt printed successfully'
    ]);
    
} catch (Exception $e) {
    // Log the error
    file_put_contents(__DIR__ . '/print_errors.log', "Print Error: " . $e->getMessage() . "\n", FILE_APPEND);
    
    // Return JSON error response
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
    http_response_code(500);
}
?>