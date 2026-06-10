// balance.js
const MIN_BALANCE = 2100;

export function getBalance() {
    try {
        const balance = localStorage.getItem('userBalance');
        return balance ? parseFloat(balance) : 0;
    } catch (error) {
        console.error('Ошибка получения баланса:', error);
        return 0;
    }
}

export function checkAccess() {
    return getBalance() >= MIN_BALANCE;
}

export function updateBalanceDisplay(element) {
    const balance = getBalance();
    element.textContent = `Баланс: ${balance.toFixed(2)} ₽`;
}

export function checkSufficientFunds(amount) {
    return getBalance() >= amount;
}

export function deductAmount(amount) {
    let balance = getBalance();
    if (balance >= amount) {
        balance -= amount;
        localStorage.setItem('userBalance', balance.toFixed(2));
        return true;
    }
    return false;
}


