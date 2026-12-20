// 🚌 Entry finho — worker "passagens-cloaker" (ClickBus-front).
// Mesma engenharia do blog-crypto; destino = clickbus-front.workers.dev.
export { createCloaker } from './index.js';
import { createCloaker } from './index.js';

const cloaker = createCloaker('cb');
export default cloaker;
