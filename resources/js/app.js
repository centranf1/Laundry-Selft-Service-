

import Alpine from 'alpinejs';
import * as bootstrap from 'bootstrap';
import DataTable from 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.css';

window.DataTable = DataTable;
window.bootstrap = bootstrap;

window.Alpine = Alpine;

Alpine.start();
