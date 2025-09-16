<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Rifa con Confeti</title>
  <style>
    body{ 
      background:#474646; 
      margin:0; 
      font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
      display: flex;
      height: 100vh;
      text-align: center;
      align-items: center;
      overflow: hidden;
       background-image: url(./img/img_1.png);
       background-repeat: no-repeat;
       background-size: cover;
    }

    h1{ 
      font-size:100px; 
      text-align:center; 
      color:red; 
      margin:24px 0 8px }

    h2, p, label{ 
      color:#fff; 
      margin:0 0 10px
    }

    h2{
      font-size: 50px;
    }

    p,label{
      font-size: 28px;
    }

    button, select{
      font-size: 20px;
    }
    
    .seccionMenu{ 
      width: min(800px, 90%); 
      margin: 20px auto; 
      padding: 50px;  
    }

    .controles{
      display:flex; 
      gap:12px; 
      flex-wrap:wrap; 
      align-items:center;
      justify-content:center; 
      margin:20px 0 30px;    
    }
    
    select, button{
      padding:10px 14px; 
      border-radius:10px; 
      border:0; 
      font-weight:600;
    }
    
    button{ 
      cursor:pointer; 
    }

    .ocultar{ 
      display:none; 
    }

    .mostrar{ 
      display:block; 
    }

    .contenedorResultado{ 
      position:relative; 
    }

    .contenedorDados{
      position:relative; height:170px; margin-top:10px;
      display:flex; align-items:center; justify-content:center; gap:80px;
    }
    .contenedorDados img{
      width:150px; height:auto; display:block; filter: drop-shadow(0 6px 12px rgba(0,0,0,.35));
      transition: transform .15s ease;
    }

    .girando img{ 
        animation: wobble .25s linear infinite; 
      }

    @keyframes wobble{
      0%{ transform: rotate(0deg) }
      50%{ transform: rotate(8deg) }
      100%{ transform: rotate(0deg) }
    }

    #modal{
      margin-top:18px; padding:16px; background:#111827; border-radius:12px;
      box-shadow: 0 10px 30px rgba(0,0,0,.35);
      text-align:center; position:relative;
    }

    #PResultadoRifa{
      font-size: 50px; 
      font-weight:800; 
      color:#f59e0b; 
      margin-top:6px;
    }

    /* Confeti */
    .confetti-stage{
      pointer-events:none;
      position:absolute;
      inset:0;
      overflow:visible;
    }
    .piece{
      position:absolute;
      top:50%; left:50%;
      width:8px; height:14px;
      opacity:0; border-radius:2px;
    }
    @keyframes burst {
      0%{ transform: translate(-50%, -50%) translate(0,0) rotate(0); opacity:1; }
      100%{ transform: translate(-50%, -50%) translate(var(--dx), var(--dy)) rotate(var(--spin)); opacity:0; }
    }
    .go .piece{
      animation: burst 900ms cubic-bezier(.2,.7,0,1) forwards;
    }
    .c1{ background:#ef4444 }
    .c2{ background:#f59e0b }
    .c3{ background:#10b981 }
    .c4{ background:#3b82f6 }
    .c5{ background:#a855f7 }
    .c6{ background:#ec4899 }

    #dado1, #dado2{
      filter: brightness(0) invert(1);
    }
  </style>
</head>

<body>
  <section class="seccionMenu">
    <h1>Rifa</h1>
    <p>Rifa para apoyar a los seleccionados Yucatecos para el Campeonato Mundial de Artes Marciales Mixtas
      <br> Tbilis, Georgia 2025</p>

    <div class="controles">
      <label for="selectRifa">Tipo de rifa:</label>
      <select id="selectRifa">
        <option value="">--Selecciona la rifa--</option>
        <option value="rifa1">Kit Escolar</option>
        <option value="rifa2">Tatuaje</option>
        <option value="rifa3">Sesión Fotografica</option>
        <option value="rifa4">Viaje</option>
      </select>

      <button id="boton">Girar</button>
      <button id="limpiar">Limpiar</button>
    </div>

    <div id="girando" class="contenedorResultado ocultar">
      <h2>Girando…</h2>
      <div class="contenedorDados" id="zonaDados">
        <img id="dado1" src="img/dados/dado_1.svg" alt="dado 1">
        <img id="dado2" src="img/dados/dado_2_1.svg" alt="dado 2">
      </div>
    </div>

    <div id="modal" class="ocultar">
      <h2>Ganador</h2>
      <p id="PResultadoRifa"></p>
      <div class="confetti-stage" id="confetti"></div>
    </div>
  </section>

<script>
  // --- Helpers mostrar/ocultar (evitan tener ambas clases a la vez) ---
  function show(el){ el.classList.add('mostrar'); el.classList.remove('ocultar'); }
  function hide(el){ el.classList.add('ocultar'); el.classList.remove('mostrar'); }

  // --- Datos ---
  const list1 = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25 ,26,27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 46, 45, 47, 48, 49, 50, 51, 52, 53,54,55, 56, 57, 58, 59, 60, 61, 63, 64, 65, 66, 67, 68, 69,70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 198, 156,160, 165, 133, 124, 157, 171, 126, 177, 127, 136, 186, 123, 137, 197, 154, 169, 150, 199, 166, 168, 145, 196,173, 174, 188, 149, 128, 143, 135, 193, 178, 187, 158, 159, 132, 172, 170, 179, 152, 191, 122, 189, 175, 147,155, 176, 184, 144, 181, 167, 182, 125, 190,153, 161, 164, 180, 185, 163, 134, 131, 194, 195, 142, 130, 183,192, 139, 248,148]


  // Caras de dados (ajusta rutas a tus SVGs reales)
  const carasDadoA = ["img/dados/dado_1.svg","img/dados/dado_2.svg","img/dados/dado_3.svg","img/dados/dado_4.svg","img/dados/dado_5.svg","img/dados/dado_6.svg"];
  const carasDadoB = ["img/dados/dado_2_1.svg","img/dados/dado_5.svg","img/dados/dado_6.svg","img/dados/dado_1.svg","img/dados/dado_3.svg","img/dados/dado_4.svg"];

  // --- DOM ---
  const selectRifa = document.getElementById("selectRifa");
  const boton      = document.getElementById("boton");
  const limpiarBtn = document.getElementById("limpiar");
  const girandoBox = document.getElementById("girando");
  const zonaDados  = document.getElementById("zonaDados");
  const dado1Img   = document.getElementById("dado1");
  const dado2Img   = document.getElementById("dado2");
  const modal      = document.getElementById("modal");
  const PResultado = document.getElementById("PResultadoRifa");
  const confettiStage = document.getElementById("confetti");

  // --- Estado animación ---
  let intervalo = null;   // setInterval del “giro”
  let girando   = false;  // para evitar clics repetidos
  let pendingTimeout = null; // setTimeout para detener el giro

  function iniciarGiro(){
    if (girando) return;
    girando = true;
    show(girandoBox);
    zonaDados.classList.add("girando");

    // Intervalo de cambio rápido de caras
    intervalo = setInterval(() => {
      dado1Img.src = carasDadoA[Math.floor(Math.random()*carasDadoA.length)];
      dado2Img.src = carasDadoB[Math.floor(Math.random()*carasDadoB.length)];
    }, 120);
  }

  function detenerGiroYMostrarResultado(){
    if (intervalo){ clearInterval(intervalo); intervalo = null; }
    zonaDados.classList.remove("girando");
    girando = false;

    hide(girandoBox);

    const tipo = selectRifa.value;
    if (!tipo){ alert("Selecciona un tipo de rifa"); return; }

    const lista = list1;
    const ganador = lista[Math.floor(Math.random()*lista.length)];

    PResultado.textContent = ganador;
    show(modal);
    lanzarConfeti();
  }

  // Click en “Girar”
  boton.addEventListener("click", () => {
    if(!selectRifa.value){ alert("Selecciona un tipo de rifa"); return; }
    iniciarGiro();
    // Guardamos el timeout para poder cancelarlo al limpiar
    pendingTimeout = setTimeout(detenerGiroYMostrarResultado, 10500);
  });

  // Limpiar todo
  limpiarBtn.addEventListener("click", () => {
    // Detener animaciones pendientes
    if (intervalo){ clearInterval(intervalo); intervalo = null; }
    if (pendingTimeout){ clearTimeout(pendingTimeout); pendingTimeout = null; }
    girando = false;

    // Ocultar secciones
    zonaDados.classList.remove("girando");
    hide(girandoBox);
    hide(modal);

    // Limpiar resultado y confeti
    PResultado.textContent = "";
    confettiStage.classList.remove("go");
    confettiStage.innerHTML = "";

    // Reset de dados y (opcional) del select
    dado1Img.src = carasDadoA[0];
    dado2Img.src = carasDadoB[0];
    // selectRifa.value = ""; // descomenta si quieres resetear el select
  });

  // --- Confeti ---
  function lanzarConfeti(){
    confettiStage.innerHTML = "";
    const colores = ["c1","c2","c3","c4","c5","c6"];

    for(let i=0;i<80;i++){
      const s = document.createElement("span");
      s.className = `piece ${colores[i % colores.length]}`;
      const angle = Math.random()*2*Math.PI;
      const radius = 120 + Math.random()*120;
      const dx = Math.cos(angle) * radius;
      const dy = Math.sin(angle) * radius + 200;
      const spin = (Math.random()<.5 ? -1 : 1) * (360 + Math.random()*720);
      s.style.setProperty("--dx", dx+"px");
      s.style.setProperty("--dy", dy+"px");
      s.style.setProperty("--spin", spin+"deg");
      s.style.animationDelay = (Math.random()*150) + "ms";
      confettiStage.appendChild(s);
    }

    // Reflow y disparo
    void confettiStage.offsetWidth;
    confettiStage.classList.add("go");

    // Quitar la clase para permitir relanzar en el próximo ganador
    setTimeout(()=> confettiStage.classList.remove("go"), 1200);
  }
</script>
</body>
</html>
