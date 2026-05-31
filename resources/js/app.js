import './bootstrap';

import $ from 'jquery';
window.$ = window.jQuery = $;

// DataTables (Vite)
import 'datatables.net';
import 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';


// IMPORT TEMPLATE CORE (WAJIB ADA FILE NYA)
// TEMPLATE VENDOR JS
import '../assets/vendor/js/helpers';
import '../assets/vendor/js/menu';
import '../assets/js/main';
/*
  Add custom scripts here
*/
import.meta.glob([
  '../assets/img/**',
  // '../assets/json/**',
  '../assets/vendor/fonts/**'
]);
