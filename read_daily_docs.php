<?php
// 2026-12-05 09:30:42

/* PHP
Topic: PHP Generators (yield)

Explanation:
- Generators allow you to create iterators without building an entire array in memory, which is ideal for large data sets.  
- They are defined using the yield keyword inside a function, pausing execution and returning a value each time they are iterated.  
- Each call to next() or a foreach loop resumes the function right after the last yield, preserving local variable states.  
- Generators improve performance and reduce memory consumption, especially when reading files, database rows, or streaming data.  
- You can also send values back into the generator using send() or terminate it early with return or throw.  

Code example with comments:

<?php
// A generator that yields the first $n Fibonacci numbers
function fibonacciGenerator(int $n): Generator {
    $a = 0;
    $b = 1;
    for ($i = 0; $i < $n; $i++) {
        // Yield the current number and pause execution
        yield $a;
        // Update the next numbers in the sequence
        $temp = $a + $b;
        $a = $b;
        $b = $temp;
    }
}

// Use the generator in a foreach loop
foreach (fibonacciGenerator(10) as $index => $value) {
    echo "Fibonacci #{$index}: {$value}\n";
}
?>
*/

/* Laravel
Laravel Service Container & Dependency Injection

The Laravel service container is a powerful tool for managing class dependencies and performing dependency injection automatically. It resolves class instances, handles their dependencies, and allows you to bind interfaces to concrete implementations. By type‑hinting dependencies in controller constructors or other class methods, Laravel will automatically inject the required objects. This promotes loose coupling, easier testing, and cleaner code. You can also bind singletons or contextual bindings for more advanced scenarios.

<?php
namespace App\Http\Controllers;

use App\Repositories\UserRepositoryInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $users;

    // The UserRepositoryInterface will be resolved automatically by the service container
    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    // Example action that uses the injected repository
    public function index()
    {
        // Retrieve all users via the repository
        $allUsers = $this->users->all();

        return view('users.index', compact('allUsers'));
    }
}

// In a service provider (e.g., App\Providers\AppServiceProvider)
public function register()
{
    // Bind the interface to a concrete implementation
    $this->app->bind(
        \App\Repositories\UserRepositoryInterface::class,
        \App\Repositories\EloquentUserRepository::class
    );

    // Example of binding a singleton
    $this->app->singleton(
        \App\Services\ReportGenerator::class,
        function ($app) {
            return new \App\Services\ReportGenerator($app->make('config')->get('reports'));
        }
    );
}

// Example repository interface
namespace App\Repositories;

interface UserRepositoryInterface
{
    public function all();
}

// Concrete implementation using Eloquent
namespace App\Repositories;

use App\Models\User;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function all()
    {
        // Return all User models
        return User::all();
    }
}
?>
*/

/* MySQL
Topic: MySQL Triggers  

Explanation:  
A trigger is a special type of stored program that is automatically invoked by MySQL when a specified data‑modification event (INSERT, UPDATE, or DELETE) occurs on a table.  
Triggers allow you to enforce complex business rules, maintain audit logs, or keep related tables in sync without requiring application‑side logic.  
They are defined per table and can have a BEFORE or AFTER timing, determining whether they run before the row is changed or after the change is committed.  
Within a trigger you can reference the old and new column values using the OLD and NEW pseudo‑records.  
Be cautious with triggers that perform heavy work, as they run in the same transaction as the statement that fired them and can affect performance.

Example – Audit log trigger for a employees table (comments start with --):

CREATE TABLE employees (
    emp_id INT PRIMARY KEY AUTO_INCREMENT,
    name   VARCHAR(100),
    salary DECIMAL(10,2)
);

CREATE TABLE employee_audit (
    audit_id   INT PRIMARY KEY AUTO_INCREMENT,
    emp_id     INT,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    old_salary DECIMAL(10,2),
    new_salary DECIMAL(10,2),
    action     ENUM('INSERT','UPDATE','DELETE')
);

-- Trigger fires after an UPDATE on employees and records salary changes
DELIMITER $$
CREATE TRIGGER trg_employee_salary_update
AFTER UPDATE ON employees
FOR EACH ROW
BEGIN
    -- Only log when the salary actually changes
    IF OLD.salary <> NEW.salary THEN
        INSERT INTO employee_audit (emp_id, old_salary, new_salary, action)
        VALUES (OLD.emp_id, OLD.salary, NEW.salary, 'UPDATE');
    END IF;
END$$
DELIMITER ;
*/

/* JavaScript
Topic: JavaScript Closures

Explanation:  
A closure is a function that retains access to the variables from its lexical scope even after that outer function has finished executing.  
Closures enable data encapsulation, allowing private state that cannot be accessed directly from the outside.  
They are created whenever an inner function references a variable defined in an outer function.  
Common uses include factories, module patterns, and maintaining state in asynchronous callbacks.  
Understanding closures is essential for writing robust, memory‑efficient JavaScript code.

Code example:
// outer function creates a private counter variable
function createCounter(initialValue) {
    let count = initialValue;                 // this variable is private

    // inner function forms a closure over 'count'
    return function step(increment) {
        count += increment;                   // can modify the private variable
        return count;                         // returns the updated count
    };
}

// using the closure
const counter = createCounter(10);            // counter is a function with its own private 'count'
console.log(counter(5));   // Output: 15
console.log(counter(3));   // Output: 18
console.log(counter(-2));  // Output: 16

// each call to createCounter gets its own independent closure
const anotherCounter = createCounter(0);
console.log(anotherCounter(1)); // Output: 1 (separate from 'counter')
*/

/* AI
Topic: Few‑Shot Prompt Engineering with the OpenAI Chat Completion API  

Explanation:  
Few‑shot prompting lets you guide a language model by providing a few example interactions within the same request, shaping its behavior without fine‑tuning. By placing clear input‑output pairs before the actual user query, the model can infer the desired pattern and produce more accurate, context‑aware responses. This technique works well for tasks like classification, transformation, or generating structured data. It is lightweight, requires only API calls, and can be adjusted on the fly by adding or modifying examples. Use it when you need rapid prototyping or when training data is scarce.

Code example (Python, using openai library):
import os
import openai

# Load your OpenAI API key from environment variable
openai.api_key = os.getenv("OPENAI_API_KEY")

# Define a list of example messages that illustrate the task
few_shot_messages = [
    {"role": "system", "content": "You are a helpful assistant that converts natural‑language dates into ISO‑8601 format."},
    {"role": "user", "content": "What is the date three weeks from today?"},
    {"role": "assistant", "content": "2024-12-26"},   # example answer
    {"role": "user", "content": "When was the day after Independence Day in 2020?"},
    {"role": "assistant", "content": "2020-07-05"}    # example answer
]

# Append the real user query after the examples
few_shot_messages.append({"role": "user", "content": "Give me the date of the last Friday of February 2025."})

# Call the Chat Completion endpoint
response = openai.ChatCompletion.create(
    model="gpt-4o-mini",
    messages=few_shot_messages,
    temperature=0.0   # deterministic output for formatting tasks
)

# Extract and print the model's reply
answer = response.choices[0].message["content"]
print("ISO‑8601 date:", answer)
*/

