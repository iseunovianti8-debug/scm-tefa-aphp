'use strict';

document.addEventListener('DOMContentLoaded', function () {

  const totalProduk    = parseInt(document.getElementById('totalProduk').innerText)    || 0;
  const totalBahan     = parseInt(document.getElementById('totalBahan').innerText)     || 0;
  const totalOrder     = parseInt(document.getElementById('totalOrder').innerText)     || 0;
  const totalPenjualan = parseInt(document.getElementById('totalPenjualan').innerText) || 0;

  // Chart 1: Produk vs Bahan
  new ApexCharts(document.getElementById('chartProductBahan'), {
    chart:   { type: 'bar', height: 300, toolbar: { show: false } },
    series:  [{ name: 'Jumlah', data: [totalProduk, totalBahan] }],
    xaxis:   { categories: ['Total Produk', 'Stok Bahan'] },
    colors:  ['#696cff'],
    plotOptions: { bar: { borderRadius: 6, columnWidth: '40%' } },
  }).render();

  // Chart 2: Order vs Penjualan
  new ApexCharts(document.getElementById('chartOrderPenjualan'), {
    chart:   { type: 'bar', height: 300, toolbar: { show: false } },
    series:  [{ name: 'Jumlah', data: [totalOrder, totalPenjualan] }],
    xaxis:   { categories: ['Total Order', 'Total Penjualan'] },
    colors:  ['#03c3ec'],
    plotOptions: { bar: { borderRadius: 6, columnWidth: '40%' } },
  }).render();

});