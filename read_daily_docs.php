<?php
// 2026-11-30 10:14:07

/* PHP
Topic: PHP Generators for Memory‑Efficient Iteration

Explanation:
A generator is a special kind of function that can pause its execution and yield values one at a time, rather than building an entire array in memory. It is defined using the yield keyword, which returns a value to the caller and retains the function’s state for the next iteration. Generators are ideal for processing large data sets, reading files line‑by‑line, or streaming results from a database query. Because only one value exists in memory at any moment, they dramatically reduce RAM usage compared to traditional loops that accumulate results. They can also receive values sent back from the caller, allowing two‑way communication during iteration.

Code example with comments:
<?php
// A simple generator that yields numbers from 1 up to $max
function generateNumbers(int $max) : Generator
{
    for ($i = 1; $i <= $max; $i++) {
        // Yield the current number and pause execution
        yield $i;
    }
}

// Using the generator in a foreach loop
foreach (generateNumbers(5) as $number) {
    // Each iteration receives the next yielded value
    echo $number . PHP_EOL;   // Outputs: 1 2 3 4 5 on separate lines
}

// Demonstrating two‑way communication: send a value back into the generator
function receiveValues(): Generator
{
    $value = yield;            // First yield waits for a value to be sent
    while (true) {
        // Process the received value (for example, double it)
        $value = $value * 2;
        // Yield the processed result and wait for the next input
        $value = yield $value;
    }
}

$gen = receiveValues();
$gen->send(null);               // Start the generator (first yield)
echo $gen->send(3) . PHP_EOL;   // Sends 3, receives 6
echo $gen->send(5) . PHP_EOL;   // Sends 5, receives 10
?>
*/

/* Laravel
Topic: Laravel Service Container and Dependency Injection  

Explanation:  
The Laravel service container is a powerful tool that manages class dependencies and performs automatic resolution. By binding abstractions to concrete implementations, you can swap classes without changing the consuming code. Dependency injection allows you to request needed services directly in constructors or controller methods, keeping your code loosely coupled and easier to test. The container resolves dependencies recursively, injecting any nested dependencies automatically. Using the container promotes a clean architecture and follows the Inversion of Control principle.

Code Example (with comments):

<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\PaymentGateway;
use App\Services\StripeGateway;
use App\Services\PaypalGateway;

class PaymentServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the PaymentGateway contract to a concrete implementation.
        // Switch the implementation by changing the class name below.
        $this->app->bind(PaymentGateway::class, function ($app) {
            // Resolve configuration value to decide which gateway to use.
            $gateway = config('services.payment_gateway');

            if ($gateway === 'stripe') {
                return new StripeGateway(
                    config('services.stripe.key'),
                    config('services.stripe.secret')
                );
            }

            // Default to PayPal if not Stripe.
            return new PaypalGateway(
                config('services.paypal.client_id'),
                config('services.paypal.secret')
            );
        });
    }
}

------------------------------------------------------------

use App\Contracts\PaymentGateway;

class OrderController extends Controller
{
    protected $paymentGateway;

    // Laravel automatically injects the concrete implementation bound above.
    public function __construct(PaymentGateway $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function charge(Request $request)
    {
        $amount = $request->input('amount');

        // Use the injected gateway to process the payment.
        $result = $this->paymentGateway->charge($amount);

        if ($result->successful()) {
            return response()->json(['status' => 'Payment successful']);
        }

        return response()->json(['status' => 'Payment failed'], 422);
    }
}

------------------------------------------------------------

interface PaymentGateway
{
    public function charge(float $amount);
}
```
*/

/* MySQL
Topic: Stored Procedures with IN, OUT, and INOUT Parameters

Explanation:  
A stored procedure is a pre‑compiled set of SQL statements that can be executed repeatedly on the MySQL server.  
Procedures can accept input parameters (IN), return values via output parameters (OUT), or both (INOUT).  
Using parameters makes the procedure flexible and helps encapsulate business logic within the database.  
When called, MySQL evaluates the procedure’s body with the supplied arguments, allowing complex operations like calculations, conditional logic, and data manipulation.  
Properly handling INOUT and OUT parameters requires declaring variables on the client side to capture returned values.

Code example (with comments):

CREATE PROCEDURE AdjustSalary(
    IN  emp_id INT,               -- employee identifier (input)
    IN  increase_pct DECIMAL(5,2),-- percentage increase (input)
    OUT new_salary DECIMAL(10,2) -- resulting salary after increase (output)
)
BEGIN
    DECLARE current_salary DECIMAL(10,2);

    -- Retrieve the employee's current salary
    SELECT salary INTO current_salary
    FROM employees
    WHERE employee_id = emp_id;

    -- Calculate the new salary
    SET new_salary = current_salary * (1 + increase_pct/100);

    -- Update the employee record with the new salary
    UPDATE employees
    SET salary = new_salary
    WHERE employee_id = emp_id;
END;

-- Example call from a client session
CALL AdjustSalary(101, 5.0, @updated_salary);   -- @updated_salary will hold the OUT value
SELECT @updated_salary;                         -- display the new salary for employee 101.
*/

/* JavaScript
Topic: JavaScript Closures

Explanation:
A closure is a function that retains access to its lexical environment even after the outer function has finished executing.  
It allows inner functions to reference variables declared in an outer scope, enabling data privacy and function factories.  
Closures are created every time a function is defined, capturing the surrounding state at that moment.  
They are commonly used for encapsulation, memoization, and maintaining state in asynchronous callbacks.  
Understanding closures is essential for mastering scopes, callbacks, and functional patterns in JavaScript.  

Code Example:
function makeCounter() {               // Outer function creates a private variable
    let count = 0;                     // This variable is captured by the inner function

    return function() {                // The returned function forms a closure
        count += 1;                    // It can read and modify 'count' even after makeCounter() ends
        console.log(count);           // Output the current count
    };
}

const counterA = makeCounter();         // Each call gets its own independent closure
counterA(); // 1
counterA(); // 2

const counterB = makeCounter();         // Separate closure with its own 'count'
counterB(); // 1
counterA(); // 3   // counterA continues from where it left off

// The closures keep their own private state without exposing 'count' to the global scope.
*/

/* AI
Topic: Retrieval‑Augmented Generation (RAG) Prompt Engineering  

Explanation:  
Retrieval‑Augmented Generation combines a language model with a vector store that returns relevant documents for a user query. Prompt engineering for RAG focuses on how to format the retrieved passages and the user question so the model can synthesize an accurate answer. Good prompts clearly separate the context, the question, and any instructions about answer style or citations. Including explicit markers (e.g., “Context:” and “Answer:”) helps the model stay on track and reduces hallucination. Experimenting with few‑shot examples in the prompt can further improve consistency across domains.  

Code example (Python, using LangChain and OpenAI API):  

import os  
from langchain.embeddings import OpenAIEmbeddings  
from langchain.vectorstores import FAISS  
from langchain.llms import OpenAI  
from langchain.prompts import PromptTemplate  

# Load API key from environment  
os.environ["OPENAI_API_KEY"] = "sk-..."  

# 1. Create a vector store from a list of documents (here we mock two short texts)  
documents = [  
    {"page_content": "Python's list comprehensions provide a concise way to create lists.", "metadata": {"source": "doc1"}},  
    {"page_content": "The pandas library offers powerful data manipulation tools for tabular data.", "metadata": {"source": "doc2"}}  
]  

embeddings = OpenAIEmbeddings()  
vector_store = FAISS.from_documents(documents, embeddings)  

# 2. Retrieve the top‑k most relevant passages for a user query  
query = "How can I create a new list from an existing list in Python?"  
retrieved = vector_store.max_marginal_relevance_search(query, k=2)  

# 3. Build a RAG prompt that clearly separates context and question  
template = """  
Context:  
{contexts}  

Question:  
{question}  

Provide a concise answer using only the information above. Cite the source in brackets, e.g., [doc1].  
Answer:"""  

prompt = PromptTemplate(  
    input_variables=["contexts", "question"],  
    template=template  
)  

# 4. Concatenate retrieved passages into a single context string  
contexts = "\\n".join([doc.page_content + " [" + doc.metadata['source'] + "]" for doc in retrieved])  

# 5. Fill the prompt template  
filled_prompt = prompt.format(contexts=contexts, question=query)  

# 6. Generate the answer with the LLM  
llm = OpenAI(temperature=0)  
answer = llm(filled_prompt)  

print("Prompt sent to model:")  
print(filled_prompt)  
print("\\nModel answer:")  
print(answer)  
*/

