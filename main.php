
<?php
abstract class Bank
{
    public string $accountNumber;
    public string $holderName;
    public float $balance;
}

class SavingAccount extends Bank
{
    private float $int_rate = 0.1;

    public function __construct(
        string $accountNumber,
        string $holderName,
        float $balance,
    ) {
        $this->accountNumber = $accountNumber;
        $this->holderName = $holderName;
        $this->balance = $balance;
    }

    public function deposit(float $amount)
    {
        if ($amount <= 0) {
            echo "Invalid deposit amount.<br>";
            return;
        }

        $this->balance += $amount;
        echo "Deposited: " . $amount . "<br>";
    }

    public function withdraw(float $amount)
    {
        if ($amount <= 0) {
            echo "Invalid withdrawal amount.<br>";
            return;
        }

        if ($this->balance < $amount) {
            echo "Not enough balance.<br>";
            return;
        }

        $this->balance -= $amount;
        echo "Withdrawn: " . $amount . "<br>";
    }

    public function interest()
    {
        $this->balance += $this->balance * $this->int_rate;
        echo "Interest applied.<br>";
    }

    public function displayAccountDetail()
    {
        echo "Account Number: " . $this->accountNumber . PHP_EOL;
        echo "Account Holder: " . $this->holderName . PHP_EOL;
        echo "Balance: " . $this->balance . PHP_EOL;
    }
}

class CurrentAccount extends Bank
{
    public function __construct(
        string $accountNumber,
        string $holderName,
        float $balance,
    ) {
        $this->accountNumber = $accountNumber;
        $this->holderName = $holderName;
        $this->balance = $balance;
    }

    public function displayAccountDetail()
    {
        echo "Account Number: " . $this->accountNumber . PHP_EOL;
        echo "Account Holder: " . $this->holderName . PHP_EOL;
        echo "Balance: " . $this->balance . PHP_EOL;
    }
}

// Creating objects

$saving_account = new SavingAccount("abc123", "Sarthak", 10000.0);

$current_account = new CurrentAccount("xyz123", "Ram", 5000.0);

// Display initial details
$saving_account->displayAccountDetail();
$current_account->displayAccountDetail();

// Saving account operations
$saving_account->deposit(1200.0);
$saving_account->withdraw(1500000);
$saving_account->withdraw(1500);
$saving_account->interest();

// Display updated balance
$saving_account->displayAccountDetail();

// extra lines of code, will probably do something later on to time pass in object oriented programming.
