import { Controller } from "https://unpkg.com/@hotwired/stimulus?module";

export default class extends Controller {
  static targets = ["num1", "num2", "selectOperator", "resultValue"];

  add(num1, num2) {
    return num1 + num2;
  }

  subtract(num1, num2) {
    return num1 - num2;
  }

  multiply(num1, num2) {
    return num1 * num2;
  }

  divide(num1, num2) {
    if (num2 === 0) {
      return "Fehler: Division durch Null ist nicht erlaubt.";
    } else {
      return num1 / num2;
    }
  }

  calculateResult() {
    const num1 = parseFloat(this.num1Target.value);
    const num2 = parseFloat(this.num2Target.value);
    const operator = this.selectOperatorTarget.value;
    let resultValue = "";

    switch (operator) {
      case "add":
        resultValue = this.add(num1, num2);
        break;
      case "subtract":
        resultValue = this.subtract(num1, num2);
        break;
      case "multiply":
        resultValue = this.multiply(num1, num2);
        break;
      case "divide":
        resultValue = this.divide(num1, num2);
        break;
    }

    if (!isNaN(num1) && !isNaN(num2) && operator) {
      this.resultValueTarget.innerHTML = `<div class="alert alert-info mt-3">Ergebnis: ${resultValue}</div>`;
    }
  }
}
