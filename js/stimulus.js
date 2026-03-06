import { Application } from "https://unpkg.com/@hotwired/stimulus?module";

import CurrenTimeController from "./controllers/currenTime_controller.js";
import HelloController from "./controllers/hello_controller.js";
import MiniCalculatorController from "./controllers/miniCalculator_controller.js";
const application = Application.start();

application.register("curren-time", CurrenTimeController);
application.register("hello", HelloController);
application.register("mini-calculator", MiniCalculatorController);
