<div data-controller="mini-calculator">
    <form method="POST">
        <div class="grid row">
            <div class="col-6 mb-3">
                <label for="number1" class="form-label">Erste Zahl</label>
                <input type="text" id="number1" name="number1" class="form-control" data-mini-calculator-target="num1"
                    data-action="input->mini-calculator#calculateResult">
            </div>
            <div class="col-6 mb-3">
                <label for="number2" class="form-label">Zweite Zahl</label>
                <input type="text" id="number2" name="number2" class="form-control" data-mini-calculator-target="num2"
                    data-action="input->mini-calculator#calculateResult">
            </div>
            <div class="col-12 mb-3">
                <label for="selectOperator" class="form-label">Mathematischer Operatoren</label>
                <select class="form-select" id="selectOperator" name="selectOperator"
                    data-mini-calculator-target="selectOperator" data-action="change->mini-calculator#calculateResult">
                    <option selected value="">Wähle den mathematischen Operator aus:</option>
                    <option value="add">Addieren</option>
                    <option value="subtract">Subtrahieren</option>
                    <option value="multiply">Multiplizieren</option>
                    <option value="divide">Dividieren</option>
                </select>
            </div>
        </div>
    </form>

    <div id="result" data-mini-calculator-target="resultValue"></div>
</div>

<script type="module">
    import "/js/stimulus.js";
</script>