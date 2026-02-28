<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-4">

<h2 class="mb-4">📊 Tableau de bord maintenance</h2>

<!-- ================= KPI ================= -->
<div class="row g-3 mb-4">

<?php
$kpis = [
['bg'=>'primary','label'=>'Demandes ouvertes','value'=>$demandesOuvertes],
['bg'=>'warning','label'=>'Interventions en cours','value'=>$demandesEnCours],
['bg'=>'success','label'=>'interventions Clôturées','value'=>$demandesCloturees],
];
?>

<?php foreach($kpis as $k): ?>
<div class="col-md-4">
<div class="card text-bg-<?= $k['bg'] ?> text-center shadow">
<div class="card-body">
<?= $k['label'] ?>
<h3 class="counter" data-target="<?= $k['value'] ?>">0</h3>
</div>
</div>
</div>
<?php endforeach; ?>

</div>

<!-- ================= GRAPHIQUES ================= -->

<div class="row g-4">

<?php
$charts = [
['id'=>'interventionsChart','title'=>'Interventions par mois','color'=>'primary'],
['id'=>'coutChart','title'=>'Coût maintenance par mois','color'=>'success'],
['id'=>'equipChart','title'=>'Top 5 équipements les plus en pannes','color'=>'danger'],
];
?>

<?php foreach($charts as $c): ?>
<div class="col-lg-6">
<div class="card shadow-sm">
<div class="card-header bg-<?= $c['color'] ?> text-white py-2">
<?= $c['title'] ?>
</div>
<div class="card-body p-2">
<div style="height:250px">
<canvas id="<?= $c['id'] ?>"></canvas>
</div>
</div>
</div>
</div>
<?php endforeach; ?>

<!-- PIECES -->
<div class="col-lg-6">
<div class="card shadow-sm">
<div class="card-header bg-secondary text-white py-2">
Top 5 pièces plus plus consommées
</div>
<div class="card-body text-center p-2">
<div style="height:250px;width:250px;margin:auto">
<canvas id="piecesChart"></canvas>
</div>
</div>
</div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {

/* ================= DATA ================= */

const dataCharts = {

interventionsChart:{
type:'line',
labels:<?= json_encode(array_column($interventionsParMois,'mois')) ?>,
data:<?= json_encode(array_column($interventionsParMois,'total')) ?>
},

coutChart:{
type:'bar',
labels:<?= json_encode(array_column($coutParMois,'mois')) ?>,
data:<?= json_encode(array_column($coutParMois,'total')) ?>
},

equipChart:{
type:'bar',
labels:<?= json_encode(array_column($equip,'designation_equip')) ?>,
data:<?= json_encode(array_column($equip,'total')) ?>
},

piecesChart:{
type:'doughnut',
labels:<?= json_encode(array_column($pieces,'designation_piece')) ?>,
data:<?= json_encode(array_column($pieces,'total')) ?>
}

};

/* ================= CREATION GRAPHIQUE ================= */

function createChart(id){

const cfg = dataCharts[id];

return new Chart(document.getElementById(id),{
type:cfg.type,
data:{
labels:cfg.labels,
datasets:[{
data:cfg.data,
tension:0.4,
fill:true
}]
},
options:{
responsive:true,
animation:{
duration:2000,
animateRotate:true
},
plugins:{
legend:{display:id==='piecesChart'}
}
}
});

}

/* ================= SCROLL ANIMATION ================= */

let chartsInstances = {};

const chartObserver = new IntersectionObserver(entries => {

entries.forEach(entry => {

const id = entry.target.id;

/* 🔥 ENTRE DANS L'ECRAN */
if(entry.isIntersecting){

/* détruire ancien graphique */
if(chartsInstances[id]){
chartsInstances[id].destroy();
}

/* recréer animation */
chartsInstances[id] =
createChart(id);

}

});

},{
threshold:0.55
});

/* attendre rendu layout */
setTimeout(()=>{
document.querySelectorAll("canvas")
.forEach(c=>chartObserver.observe(c));
},300);

/* ================= KPI COUNTER ================= */

const counters=document.querySelectorAll('.counter');

const counterObserver=new IntersectionObserver(entries=>{

entries.forEach(entry=>{

if(entry.isIntersecting){

const el=entry.target;
const target=+el.dataset.target;

let count=0;

const update=()=>{

count+=Math.ceil(target/40);

if(count<target){
el.innerText=count;
requestAnimationFrame(update);
}else{
el.innerText=target.toLocaleString();
}

};

update();
counterObserver.unobserve(el);

}

});

},{threshold:0.6});

counters.forEach(c=>counterObserver.observe(c));

});
</script>

<?= $this->endSection() ?>