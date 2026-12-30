const byId = id => document.getElementById(id);
const amount = byId('amount');
const from = byId('from');
const to = byId('to');
const swap = byId('swap');

async function loadRates() {
    try {
        const response = await fetch('api/rates.php');
        if (!response.ok) throw new Error('Rates unavailable');
        const {date, rates} = await response.json();
        byId('date').textContent = 'Kurs za ' + date.split('-').reverse().join('.') + '.';
        for (const select of [from, to]) {
            for (const code of Object.keys(rates)) select.add(new Option(code, code));
            select.disabled = false;
        }
        to.selectedIndex = 1;
        swap.disabled = false;

        function convert() {
            const rate = rates[to.value] / rates[from.value];
            const value = amount.valueAsNumber * rate;
            byId('result').textContent = Number.isFinite(value) && value >= 0
                ? value.toLocaleString('bs-BA', {minimumFractionDigits: 2, maximumFractionDigits: 2})
                : '–';
            byId('status').textContent = '1 ' + from.value + ' = ' +
                rate.toLocaleString('bs-BA', {maximumFractionDigits: 5}) + ' ' + to.value;
        }
        for (const control of [amount, from, to]) control.addEventListener('input', convert);
        swap.onclick = () => {
            [from.value, to.value] = [to.value, from.value];
            convert();
        };
        convert();
    } catch {
        byId('status').textContent = 'Kursevi trenutno nisu dostupni. Osvježi stranicu za novi pokušaj.';
    }
}
loadRates();
