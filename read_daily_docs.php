<?php
// 2026-11-29 09:04:07

/* PHP
PHP Generators  
A generator is a special type of function that can be paused and resumed, allowing it to produce a sequence of values over time without building an entire array in memory.  
They are defined using the yield keyword, which returns a value to the caller while preserving the function’s state for the next iteration.  
Generators are ideal for processing large data sets, streaming files, or implementing lazy evaluation where you only need each item when required.  
Because they keep only the current value in memory, they significantly reduce memory consumption compared to returning full arrays.  
You can also send values back into a generator using send() or terminate it early with return or throw.  

Example – a generator that reads a large CSV file line by line:

function readCsvGenerator(string $filePath) {  
    $handle = fopen($filePath, 'r');                 // Open the file for reading  
    if ($handle === false) {  
        throw new RuntimeException('Cannot open file');  
    }  
    while (($row = fgetcsv($handle)) !== false) {   // Read each CSV row  
        yield $row;                                 // Yield the row to the caller  
    }  
    fclose($handle);                                // Close the file when done  
}  

// Using the generator  
$csvFile = 'large-data.csv';  
foreach (readCsvGenerator($csvFile) as $index => $dataRow) {  
    // Process each $dataRow here; only one row is in memory at a time  
    echo "Row $index: " . implode(', ', $dataRow) . PHP_EOL;  
}  
*/

/* Laravel
Topic: Laravel Service Container and Automatic Dependency Injection

Explanation:  
The Laravel service container is a powerful tool that manages class dependencies and performs dependency injection automatically. By binding interfaces to concrete classes, you tell the container which implementation to resolve when a type‑hint is encountered. This promotes loose coupling and makes testing easier because implementations can be swapped without changing dependent code. Bindings are typically defined in service providers during the register phase. When a controller or any class requests a dependency via type‑hinting, the container resolves and injects the appropriate instance.

Code example with comments (plain PHP, no markdown):

<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\PaymentGateway;
use App\Services\StripePaymentGateway;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the PaymentGateway interface to the Stripe implementation
        $this->app->bind(PaymentGateway::class, StripePaymentGateway::class);
    }
}
?>

<?php
namespace App\Http\Controllers;

use App\Services\PaymentGateway;

class OrderController extends Controller
{
    protected $paymentGateway;

    // Laravel automatically injects the bound StripePaymentGateway instance
    public function __construct(PaymentGateway $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function store()
    {
        // Use the injected payment gateway to process a charge
        $this->paymentGateway->charge(1500, 'usd'); // amount in cents, currency code
    }
}
?>

<?php
// Example interface defining the contract for a payment gateway
namespace App\Services;

interface PaymentGateway
{
    public function charge(int $amount, string $currency);
}
?>

<?php
// Concrete implementation using Stripe's API
namespace App\Services;

class StripePaymentGateway implements PaymentGateway
{
    public function charge(int $amount, string $currency)
    {
        // Here you would call Stripe's SDK to create a charge
        // For illustration, we'll just simulate a successful charge
        return "Charged {$amount} {$currency} via Stripe.";
    }
}
?>
*/

/* MySQL
Topic Name: Common Table Expressions (CTEs) and Recursive Queries

Explanation:
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs are defined using the WITH clause and improve readability by allowing you to break complex queries into logical building blocks.  
Recursive CTEs extend this concept by repeatedly applying a query to its own result, enabling hierarchical data traversal such as organizational charts or tree structures.  
They are evaluated in a single statement, so there is no need for temporary tables or multiple round‑trips to the server.  
Recursive CTEs consist of an anchor member (the base case) and a recursive member that references the CTE itself, combined with UNION ALL to iterate until no new rows are produced.  

Code Example:
-- Create a table to store an employee hierarchy
CREATE TABLE employees (
    emp_id INT PRIMARY KEY,
    name VARCHAR(50),
    manager_id INT NULL,
    FOREIGN KEY (manager_id) REFERENCES employees(emp_id)
);

-- Insert sample data
INSERT INTO employees (emp_id, name, manager_id) VALUES
(1, 'Alice', NULL),      -- top‑level manager
(2, 'Bob', 1),
(3, 'Carol', 1),
(4, 'David', 2),
(5, 'Eve', 2),
(6, 'Frank', 3);

-- Recursive CTE to list all subordinates of a given manager (e.g., manager_id = 1)
WITH RECURSIVE subordinates AS (
    -- Anchor member: start with the direct reports of the chosen manager
    SELECT emp_id, name, manager_id, 1 AS level
    FROM employees
    WHERE manager_id = 1

    UNION ALL

    -- Recursive member: find employees whose manager is in the current result set
    SELECT e.emp_id, e.name, e.manager_id, s.level + 1
    FROM employees e
    INNER JOIN subordinates s ON e.manager_id = s.emp_id
)
SELECT emp_id, name, manager_id, level
FROM subordinates
ORDER BY level, emp_id;
*/

/* JavaScript
Topic: Closures in JavaScript  

Explanation:  
A closure is a function that retains access to its lexical scope even when that function is executed outside of its original context.  
Closures enable data privacy by encapsulating variables that cannot be reached directly from the outside.  
They are created each time a function is defined, capturing the surrounding environment at that moment.  
Common use‑cases include factory functions, event handlers, and maintaining state in asynchronous code.  
Understanding closures is essential for mastering advanced patterns like currying and module design.  

Code example:  
function makeCounter() {               // Outer function creates a private variable
    let count = 0;                     // This variable is captured by the inner function
    return function() {               // The returned function forms a closure
        count++;                       // It can read and modify 'count' each call
        console.log('Current count:', count);
    };
}                                      // 'makeCounter' finishes, but the closure lives on  

const counterA = makeCounter();        // Each call gets its own independent closure
counterA(); // Current count: 1
counterA(); // Current count: 2  

const counterB = makeCounter();        // Separate closure with its own 'count' variable
counterB(); // Current count: 1
counterA(); // Current count: 3   // counterA still remembers its own count value  
*/

/* AI
Topic: Few‑Shot Prompt Engineering with OpenAI’s Chat Completion API  

Explanation:  
Few‑shot prompting supplies the model with a small number of example interactions before the actual user query, guiding it toward the desired format or style. By placing these demonstrations in the “system” or “user” messages, you can shape responses without any fine‑tuning. This technique works well for tasks like structured data extraction, code generation, or consistent tone. The key is to keep examples clear, concise, and representative of the target output. Adjust the number of shots and the placement of examples to balance context length against performance.

Code example (Node.js, using the official OpenAI library):
```javascript
const { Configuration, OpenAIApi } = require("openai");

// Set up the client with your API key
const configuration = new Configuration({
    apiKey: process.env.OPENAI_API_KEY,
});
const openai = new OpenAIApi(configuration);

// Define a few‑shot prompt: system message sets the role, then two example Q&A pairs
const messages = [
    { role: "system", content: "You are an assistant that converts plain English descriptions of SQL queries into valid PostgreSQL statements." },
    // Example 1
    { role: "user", content: "List the names of all customers who placed an order in 2023." },
    { role: "assistant", content: "SELECT name FROM customers WHERE id IN (SELECT customer_id FROM orders WHERE EXTRACT(YEAR FROM order_date) = 2023);" },
    // Example 2
    { role: "user", content: "Count how many products have a price above $100." },
    { role: "assistant", content: "SELECT COUNT(*) FROM products WHERE price > 100;" },
    // The actual user query
    { role: "user", content: "Show the email addresses of users who have not logged in the past 90 days." }
];

// Call the chat completion endpoint
async function generateSQL() {
    try {
        const response = await openai.createChatCompletion({
            model: "gpt-4o-mini",
            messages: messages,
            temperature: 0.0, // deterministic output for code
        });
        console.log("Generated SQL:", response.data.choices[0].message.content.trim());
    } catch (error) {
        console.error("Error calling OpenAI:", error);
    }
}

generateSQL();
```
*/

