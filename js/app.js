// Proyecto Kittys - Programacion del lado del cliente (JavaScript + localStorage + XML)

const STORAGE_KEY = "kittys_cliente_state_v2";

const DEFAULT_XML_TEXT = `<?xml version="1.0" encoding="UTF-8"?>
<proyectoKittys>
  <evento>
    <nombre>Congreso y Clinica Academia de Voleibol Kittys 2026</nombre>
    <sede>Kittys Arena, Torreon, Coahuila</sede>
    <fechas>15 al 18 de octubre de 2026</fechas>
  </evento>
  <programa>
    <actividad>
      <dia>Jueves</dia>
      <hora>09:00 - 11:00</hora>
      <titulo>Recepcion y defensa baja</titulo>
      <tipo>Clinica</tipo>
      <sala>Cancha Central</sala>
      <ponente>Coach Laura Mendez</ponente>
    </actividad>
    <actividad>
      <dia>Jueves</dia>
      <hora>16:00 - 18:00</hora>
      <titulo>Saque y transicion</titulo>
      <tipo>Entrenamiento</tipo>
      <sala>Cancha 2</sala>
      <ponente>Coach Carlos Rivera</ponente>
    </actividad>
    <actividad>
      <dia>Viernes</dia>
      <hora>10:00 - 12:00</hora>
      <titulo>Sistemas tacticos y bloqueo</titulo>
      <tipo>Clinica</tipo>
      <sala>Sala Tactica</sala>
      <ponente>Coach Roberto Salgado</ponente>
    </actividad>
    <actividad>
      <dia>Sabado</dia>
      <hora>11:00 - 13:30</hora>
      <titulo>Partido de fogueo Kittys</titulo>
      <tipo>Fogueo</tipo>
      <sala>Cancha Central</sala>
      <ponente>Comite Tecnico Kittys</ponente>
    </actividad>
  </programa>
  <ponencias>
    <ponencia id="1">
      <titulo>Defensa de campo y cobertura</titulo>
      <ponente>Coach Laura Mendez</ponente>
      <horario>Jueves 09:00 hrs</horario>
      <area>Defensa</area>
      <resumen>Posicionamiento, lectura de remate y cobertura ofensiva para jugadores y equipos.</resumen>
    </ponencia>
    <ponencia id="2">
      <titulo>Armado y distribucion ofensiva</titulo>
      <ponente>Coach Roberto Salgado</ponente>
      <horario>Viernes 10:00 hrs</horario>
      <area>Armado</area>
      <resumen>Toma de decisiones del acomodador y coordinacion con atacantes por las bandas y centro.</resumen>
    </ponencia>
    <ponencia id="3">
      <titulo>Remate y bloqueo en red</titulo>
      <ponente>Coach Andres Dominguez</ponente>
      <horario>Viernes 16:30 hrs</horario>
      <area>Ataque y bloqueo</area>
      <resumen>Carrera de aproximacion, salto, golpeo y desplazamiento lateral en bloqueo.</resumen>
    </ponencia>
  </ponencias>
  <memoria>
    <documento>
      <archivo>reglamento-kittys-2026.pdf</archivo>
      <titulo>Reglamento Oficial Kittys 2026</titulo>
      <autor>Comite Kittys</autor>
      <anio>2026</anio>
      <categoria>Reglamento</categoria>
    </documento>
    <documento>
      <archivo>manual-tecnico-voleibol-2025.pdf</archivo>
      <titulo>Manual Tecnico de Voleibol</titulo>
      <autor>Coach Laura Mendez</autor>
      <anio>2025</anio>
      <categoria>Manual</categoria>
    </documento>
    <documento>
      <archivo>memoria-copa-kittys-2024.pdf</archivo>
      <titulo>Memoria Copa Kittys 2024</titulo>
      <autor>Coordinacion Deportiva</autor>
      <anio>2024</anio>
      <categoria>Memoria</categoria>
    </documento>
  </memoria>
  <cuotas>
    <cuota id="1">
      <nombre>Pase Jugador - Temporada y Clinicas</nombre>
      <rol>participante</rol>
      <precio>850.00</precio>
      <cupo>40</cupo>
      <ventas>12</ventas>
      <descripcion>Clinicas en cancha, partidos de fogueo y credencial oficial.</descripcion>
    </cuota>
    <cuota id="2">
      <nombre>Acreditacion Coach / Ponente</nombre>
      <rol>ponente</rol>
      <precio>450.00</precio>
      <cupo>15</cupo>
      <ventas>4</ventas>
      <descripcion>Espacio para clinica tecnica, sala tactica y constancia.</descripcion>
    </cuota>
    <cuota id="3">
      <nombre>Jersey Oficial Kittys Rosa/Negro</nombre>
      <rol>producto</rol>
      <precio>650.00</precio>
      <cupo>25</cupo>
      <ventas>8</ventas>
      <descripcion>Jersey oficial de la academia con diseno rosa y negro.</descripcion>
    </cuota>
  </cuotas>
</proyectoKittys>`;

function getDefaultEquipoVnl() {
  return [
    {
      slot: "P4 - Delantera Izquierda",
      zona: "delantera",
      nombre: "Fili",
      dorsal: "7",
      rol: "Atacante Receptor",
      foto: "img/equipo/fili-7.jpg"
    },
    {
      slot: "P3 - Delantera Centro",
      zona: "delantera",
      nombre: "Antuan",
      dorsal: "21",
      rol: "Central",
      foto: "img/equipo/antuan-21.jpg"
    },
    {
      slot: "P2 - Delantera Derecha",
      zona: "delantera",
      nombre: "Raul",
      dorsal: "22",
      rol: "Opuesto",
      foto: "img/equipo/raul-22.jpg"
    },
    {
      slot: "P5 - Zaguera Izquierda",
      zona: "zaguera",
      nombre: "Ichi",
      dorsal: "1",
      rol: "Atacante Receptor",
      foto: "img/equipo/ichi-1.jpg"
    },
    {
      slot: "P6 - Zaguera Centro",
      zona: "zaguera",
      nombre: "Cris",
      dorsal: "2",
      rol: "Libero",
      foto: "img/equipo/cris-2.jpg"
    },
    {
      slot: "P1 - Zaguera Derecha",
      zona: "zaguera",
      nombre: "Rodri",
      dorsal: "12",
      rol: "Colocador",
      foto: "img/equipo/rodri-12.jpg"
    }
  ];
}

function getDefaultState() {
  return {
    usuarioActual: {
      nombre: "Invitado Kittys",
      correo: "invitado@kittys.mx",
      rol: "participante",
      detalle: "Sin registro capturado aun"
    },
    registros: [
      {
        nombre: "Sofia Martinez",
        correo: "sofia@ejemplo.com",
        rol: "participante",
        detalle: "Club Kittys (Presencial)",
        fecha: "2026-12-05 10:00"
      },
      {
        nombre: "Coach Laura Mendez",
        correo: "laura@ejemplo.com",
        rol: "ponente",
        detalle: "Clinica: Defensa de campo y cobertura",
        fecha: "2026-12-05 10:15"
      }
    ],
    productosCuotas: [
      {
        id: 1,
        nombre: "Pase Jugador - Temporada y Clinicas",
        rol: "participante",
        precio: 850.00,
        cupo: 40,
        ventas: 12,
        descripcion: "Clinicas en cancha, partidos de fogueo y credencial oficial."
      },
      {
        id: 2,
        nombre: "Acreditacion Coach / Ponente",
        rol: "ponente",
        precio: 450.00,
        cupo: 15,
        ventas: 4,
        descripcion: "Espacio para clinica tecnica, sala tactica y constancia."
      },
      {
        id: 3,
        nombre: "Jersey Oficial Kittys Rosa/Negro",
        rol: "producto",
        precio: 650.00,
        cupo: 25,
        ventas: 8,
        descripcion: "Jersey oficial de la academia con diseno rosa y negro."
      }
    ],
    equipoVnl: getDefaultEquipoVnl(),
    pagos: [],
    ultimoRecibo: null
  };
}

function loadState() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) {
      const def = getDefaultState();
      saveState(def);
      return def;
    }
    const parsed = JSON.parse(raw);
    return Object.assign(getDefaultState(), parsed);
  } catch (e) {
    return getDefaultState();
  }
}

function saveState(state) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  } catch (e) {
    // Ignorar errores de almacenamiento si aplica
  }
}

async function loadXmlDoc() {
  try {
    const resp = await fetch("xml/kittys.xml");
    if (resp.ok) {
      const txt = await resp.text();
      const doc = new DOMParser().parseFromString(txt, "application/xml");
      if (!doc.querySelector("parsererror")) {
        return doc;
      }
    }
  } catch (e) {
    // Fallback cuando se abre sin servidor
  }
  return new DOMParser().parseFromString(DEFAULT_XML_TEXT, "application/xml");
}

function getTagText(parent, tagName, fallback = "") {
  const el = parent.querySelector(tagName);
  return el && el.textContent ? el.textContent.trim() : fallback;
}

function renderStatusBar(state) {
  const elUser = document.getElementById("estado-usuario");
  const elRol = document.getElementById("estado-rol");
  if (elUser) elUser.textContent = state.usuarioActual.nombre;
  if (elRol) elRol.textContent = state.usuarioActual.rol;
}

function initHome(state) {
  const cont = document.getElementById("tarjetas-cuotas-home");
  if (!cont) return;

  cont.innerHTML = "";
  state.productosCuotas.forEach((item) => {
    const art = document.createElement("article");
    art.className = "tarjeta";
    art.innerHTML = `
      <span class="etiqueta">Perfil: ${item.rol}</span>
      <h3>${item.nombre}</h3>
      <p>${item.descripcion}</p>
      <p><strong>Precio:</strong> $${Number(item.precio).toFixed(2)} MXN</p>
      <p><strong>Cupo disponible:</strong> ${item.cupo} &nbsp;|&nbsp; <strong>Ventas:</strong> ${item.ventas}</p>
      <a href="pagos.html?producto=${item.id}" class="boton">Seleccionar en Pagos</a>
    `;
    cont.appendChild(art);
  });
}

async function initPrograma() {
  const tbody = document.getElementById("tbody-programa");
  if (!tbody) return;

  const xmlDoc = await loadXmlDoc();
  const nodes = Array.from(xmlDoc.querySelectorAll("programa > actividad"));
  const actividades = nodes.map((n) => ({
    dia: getTagText(n, "dia"),
    hora: getTagText(n, "hora"),
    titulo: getTagText(n, "titulo"),
    tipo: getTagText(n, "tipo"),
    sala: getTagText(n, "sala"),
    ponente: getTagText(n, "ponente")
  }));

  const selDia = document.getElementById("filtro-dia");
  const selTipo = document.getElementById("filtro-tipo");
  const selSala = document.getElementById("filtro-sala");
  const formFiltro = document.getElementById("form-filtro-programa");

  function pintarTabla() {
    const fDia = selDia ? selDia.value : "todos";
    const fTipo = selTipo ? selTipo.value : "todos";
    const fSala = selSala ? selSala.value : "todos";

    const filtradas = actividades.filter((a) => {
      if (fDia !== "todos" && a.dia.toLowerCase() !== fDia.toLowerCase()) return false;
      if (fTipo !== "todos" && a.tipo.toLowerCase() !== fTipo.toLowerCase()) return false;
      if (fSala !== "todos" && a.sala.toLowerCase() !== fSala.toLowerCase()) return false;
      return true;
    });

    tbody.innerHTML = "";
    if (filtradas.length === 0) {
      tbody.innerHTML = `<tr><td colspan="6">No hay actividades que coincidan con el filtro.</td></tr>`;
      return;
    }

    filtradas.forEach((a) => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${a.dia}</td>
        <td>${a.hora}</td>
        <td>${a.titulo}</td>
        <td>${a.tipo}</td>
        <td>${a.sala}</td>
        <td>${a.ponente}</td>
      `;
      tbody.appendChild(tr);
    });
  }

  if (formFiltro) {
    formFiltro.addEventListener("submit", (e) => {
      e.preventDefault();
      pintarTabla();
    });
  }
  [selDia, selTipo, selSala].forEach((s) => {
    if (s) s.addEventListener("change", pintarTabla);
  });

  pintarTabla();
}

async function initPonencias() {
  const listaEl = document.getElementById("lista-ponencias");
  const detalleEl = document.getElementById("detalle-ponencia");
  if (!listaEl || !detalleEl) return;

  const xmlDoc = await loadXmlDoc();
  const nodes = Array.from(xmlDoc.querySelectorAll("ponencias > ponencia"));
  const ponencias = nodes.map((n, idx) => ({
    id: Number(n.getAttribute("id") || idx + 1),
    titulo: getTagText(n, "titulo"),
    ponente: getTagText(n, "ponente"),
    horario: getTagText(n, "horario"),
    area: getTagText(n, "area"),
    resumen: getTagText(n, "resumen")
  }));

  function mostrarDetalle(p) {
    detalleEl.innerHTML = `
      <span class="etiqueta">Area: ${p.area}</span>
      <h3>${p.titulo}</h3>
      <p><strong>Ponente:</strong> ${p.ponente}</p>
      <p><strong>Horario:</strong> ${p.horario}</p>
      <p><strong>Resumen:</strong> ${p.resumen}</p>
      <a href="registro.html?rol=ponente" class="boton">Registrarme</a>
    `;
  }

  listaEl.innerHTML = "";
  ponencias.forEach((p) => {
    const div = document.createElement("div");
    div.style.cssText = "margin-bottom:12px; padding-bottom:10px; border-bottom:1px solid #e4e4e7;";
    div.innerHTML = `
      <strong>${p.titulo}</strong><br>
      <span>${p.ponente} - ${p.horario}</span><br>
      <button type="button" class="boton" style="margin-top:6px;">Ver detalle</button>
    `;
    div.querySelector("button").addEventListener("click", () => mostrarDetalle(p));
    listaEl.appendChild(div);
  });

  if (ponencias.length > 0) {
    mostrarDetalle(ponencias[0]);
  }
}

async function initMemoria() {
  const gridEl = document.getElementById("grid-memoria");
  if (!gridEl) return;

  const xmlDoc = await loadXmlDoc();
  const nodes = Array.from(xmlDoc.querySelectorAll("memoria > documento"));
  const docs = nodes.map((n) => ({
    archivo: getTagText(n, "archivo"),
    titulo: getTagText(n, "titulo"),
    autor: getTagText(n, "autor"),
    anio: getTagText(n, "anio"),
    categoria: getTagText(n, "categoria")
  }));

  const selAnio = document.getElementById("filtro-anio");
  const selCat = document.getElementById("filtro-categoria");
  const formFiltro = document.getElementById("form-filtro-memoria");

  function pintarDocs() {
    const fAnio = selAnio ? selAnio.value : "todos";
    const fCat = selCat ? selCat.value : "todos";

    const filtrados = docs.filter((d) => {
      if (fAnio !== "todos" && d.anio !== fAnio) return false;
      if (fCat !== "todos" && d.categoria.toLowerCase() !== fCat.toLowerCase()) return false;
      return true;
    });

    gridEl.innerHTML = "";
    if (filtrados.length === 0) {
      gridEl.innerHTML = `<p>No hay documentos para ese filtro.</p>`;
      return;
    }

    filtrados.forEach((d) => {
      const art = document.createElement("article");
      art.className = "tarjeta";
      art.innerHTML = `
        <span class="etiqueta">PDF - ${d.anio}</span>
        <h3>${d.titulo}</h3>
        <p><strong>Archivo:</strong> ${d.archivo}</p>
        <p><strong>Autor:</strong> ${d.autor}</p>
        <p><strong>Categoria:</strong> ${d.categoria}</p>
        <a href="docs/${d.archivo}" target="_blank" class="boton">Ver PDF</a>
      `;
      gridEl.appendChild(art);
    });
  }

  if (formFiltro) {
    formFiltro.addEventListener("submit", (e) => {
      e.preventDefault();
      pintarDocs();
    });
  }
  [selAnio, selCat].forEach((s) => {
    if (s) s.addEventListener("change", pintarDocs);
  });

  pintarDocs();
}

function initRegistro(state) {
  const form = document.getElementById("form-registro");
  if (!form) return;

  const selRol = document.getElementById("rol");
  const secParticipante = document.getElementById("seccion-participante");
  const secPonente = document.getElementById("seccion-ponente");

  const params = new URLSearchParams(window.location.search);
  if (params.get("rol") === "ponente" && selRol) {
    selRol.value = "ponente";
  }

  function actualizarSeccionRol() {
    const rolVal = selRol ? selRol.value : "participante";
    if (secParticipante && secPonente) {
      if (rolVal === "ponente") {
        secParticipante.classList.add("oculto");
        secPonente.classList.remove("oculto");
      } else {
        secPonente.classList.add("oculto");
        secParticipante.classList.remove("oculto");
      }
    }
  }

  if (selRol) selRol.addEventListener("change", actualizarSeccionRol);
  actualizarSeccionRol();

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const rol = selRol.value;
    const nombre = document.getElementById("nombre").value.trim();
    const correo = document.getElementById("correo").value.trim();
    const institucion = document.getElementById("institucion").value.trim();
    const asistencia = document.getElementById("asistencia").value;
    const tituloPonencia = document.getElementById("titulo_ponencia").value.trim();
    const areaTematica = document.getElementById("area_tematica").value;
    const resumen = document.getElementById("resumen").value.trim();

    const errNombre = document.getElementById("err-nombre");
    const errCorreo = document.getElementById("err-correo");
    if (errNombre) errNombre.textContent = "";
    if (errCorreo) errCorreo.textContent = "";

    let valido = true;
    if (nombre.length < 2) {
      if (errNombre) errNombre.textContent = "Ingresa tu nombre completo.";
      valido = false;
    }
    if (!correo.includes("@") || !correo.includes(".")) {
      if (errCorreo) errCorreo.textContent = "Ingresa un correo valido.";
      valido = false;
    }
    if (!valido) return;

    const detalle = rol === "ponente"
      ? `Ponencia: ${tituloPonencia || "Sin titulo"} (${areaTematica})`
      : `${institucion || "Club Kittys"} (${asistencia})`;

    state.usuarioActual = { nombre, correo, rol, detalle };
    state.registros.push({
      nombre,
      correo,
      rol,
      detalle,
      fecha: new Date().toISOString().slice(0, 16).replace("T", " ")
    });
    saveState(state);
    renderStatusBar(state);

    window.location.href = `pagos.html?rol=${encodeURIComponent(rol)}`;
  });
}

function descargarReciboPdfCliente(recibo) {
  const esc = (str) => String(str || "")
    .normalize("NFD").replace(/[\u0300-\u036f]/g, "")
    .replace(/\\/g, "\\\\")
    .replace(/\(/g, "\\(")
    .replace(/\)/g, "\\)");

  const lines = [
    "ACADEMIA DE VOLEIBOL KITTYS - RECIBO DE PAGO",
    "--------------------------------------------------",
    "Folio: " + recibo.folio,
    "Fecha: " + recibo.fecha,
    "Cliente: " + recibo.cliente + " (" + recibo.rol + ")",
    "Concepto: " + recibo.concepto,
    "Monto pagado: $" + recibo.monto + " MXN",
    "Metodo de pago: " + recibo.metodo,
    "Cupo restante: " + recibo.cupoRestante + " | Ventas acumuladas: " + recibo.ventasTotales
  ];

  const streamParts = ["BT", "/F1 14 Tf", "50 730 Td"];
  lines.forEach((line, idx) => {
    if (idx === 1) streamParts.push("/F1 11 Tf");
    if (idx === 0) streamParts.push(`(${esc(line)}) Tj`);
    else streamParts.push(`0 -24 Td (${esc(line)}) Tj`);
  });
  streamParts.push("ET");
  const streamStr = streamParts.join("\n");

  const objs = [
    "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n",
    "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n",
    `3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n`,
    `4 0 obj << /Length ${streamStr.length} >> stream\n${streamStr}\nendstream endobj\n`,
    "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
  ];

  let pdf = "%PDF-1.4\n";
  const offsets = [];
  objs.forEach((o) => {
    offsets.push(pdf.length);
    pdf += o;
  });
  const xrefPos = pdf.length;
  pdf += `xref\n0 ${objs.length + 1}\n0000000000 65535 f \n`;
  offsets.forEach((off) => {
    pdf += `${String(off).padStart(10, "0")} 00000 n \n`;
  });
  pdf += `trailer << /Size ${objs.length + 1} /Root 1 0 R >>\nstartxref\n${xrefPos}\n%%EOF\n`;

  const blob = new Blob([pdf], { type: "application/pdf" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = `recibo-${recibo.folio}.pdf`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  setTimeout(() => URL.revokeObjectURL(url), 1500);
}

function initPagos(state) {
  const gridPagos = document.getElementById("grid-pagos");
  const cajaRecibo = document.getElementById("caja-recibo");
  if (!gridPagos) return;

  const params = new URLSearchParams(window.location.search);
  const prodSel = Number(params.get("producto") || 0);

  function renderRecibo(recibo) {
    if (!cajaRecibo || !recibo) return;
    cajaRecibo.classList.remove("oculto");
    cajaRecibo.innerHTML = `
      <h3>Pago registrado con PayPal - Folio: ${recibo.folio}</h3>
      <p><strong>Cliente:</strong> ${recibo.cliente} (${recibo.rol})</p>
      <p><strong>Concepto:</strong> ${recibo.concepto} — <strong>Monto:</strong> $${recibo.monto} MXN</p>
      <p><strong>Cupo restante:</strong> ${recibo.cupoRestante} &nbsp;|&nbsp; <strong>Ventas acumuladas:</strong> ${recibo.ventasTotales}</p>
      <div class="acciones-banner">
        <button type="button" id="btn-descargar-pdf" class="boton">Descargar Recibo en PDF</button>
        <a href="admin.html" class="boton-secundario">Ver en Administrador</a>
      </div>
    `;
    const btnPdf = document.getElementById("btn-descargar-pdf");
    if (btnPdf) {
      btnPdf.addEventListener("click", () => descargarReciboPdfCliente(recibo));
    }
  }

  function renderTarjetasPago() {
    gridPagos.innerHTML = "";
    state.productosCuotas.forEach((item) => {
      const art = document.createElement("article");
      art.className = "tarjeta";
      if (prodSel === item.id) {
        art.style.borderColor = "#ff1e8a";
        art.style.borderWidth = "2px";
      }
      art.innerHTML = `
        <span class="etiqueta">Perfil: ${item.rol}</span>
        <h3>${item.nombre}</h3>
        <p>${item.descripcion}</p>
        <p><strong>Cuota / Precio:</strong> $${Number(item.precio).toFixed(2)} MXN</p>
        <p><strong>Cupo disponible:</strong> <span class="cupo-val">${item.cupo}</span> &nbsp;|&nbsp; <strong>Ventas:</strong> <span class="ventas-val">${item.ventas}</span></p>
        <button type="button" class="boton btn-pagar" ${item.cupo <= 0 ? "disabled" : ""}>
          Pagar con PayPal ($${Number(item.precio).toFixed(2)})
        </button>
      `;

      art.querySelector(".btn-pagar").addEventListener("click", () => {
        if (item.cupo <= 0) return;
        item.cupo = Number(item.cupo) - 1;
        item.ventas = Number(item.ventas) + 1;

        const folio = "KTS-" + new Date().toISOString().slice(0, 10).replace(/-/g, "") + "-" + Math.floor(1000 + Math.random() * 9000);
        const recibo = {
          folio,
          idProducto: item.id,
          concepto: item.nombre,
          cliente: state.usuarioActual.nombre,
          rol: item.rol,
          monto: Number(item.precio).toFixed(2),
          metodo: "PayPal",
          fecha: new Date().toISOString().slice(0, 19).replace("T", " "),
          cupoRestante: item.cupo,
          ventasTotales: item.ventas
        };

        state.pagos.push(recibo);
        state.ultimoRecibo = recibo;
        saveState(state);
        renderTarjetasPago();
        renderRecibo(recibo);
      });

      gridPagos.appendChild(art);
    });
  }

  renderTarjetasPago();
  if (state.ultimoRecibo) {
    renderRecibo(state.ultimoRecibo);
  }
}

function initEquipoOficial(state) {
  const filaDel = document.getElementById("fila-delantera-vnl");
  const filaZag = document.getElementById("fila-zaguera-vnl");
  const tbodyEq = document.getElementById("tbody-equipo-oficial");
  if (!filaDel && !filaZag && !tbodyEq) return;

  const defaults = getDefaultEquipoVnl();
  if (!Array.isArray(state.equipoVnl) || state.equipoVnl.length !== 6) {
    state.equipoVnl = defaults;
    saveState(state);
  } else {
    state.equipoVnl = state.equipoVnl.map((item, i) => Object.assign({}, defaults[i], item || {}));
  }

  function crearTarjetaJugador(jug) {
    const div = document.createElement("div");
    div.className = "jugador-cancha";

    const marco = document.createElement("div");
    marco.className = "jugador-foto-marco";

    const img = document.createElement("img");
    img.src = jug.foto || "img/kitty-guino.png";
    img.alt = `${jug.nombre} - Dorsal ${jug.dorsal}`;
    img.onerror = function () {
      this.onerror = null;
      this.src = "img/kitty-guino.png";
    };

    marco.appendChild(img);
    div.appendChild(marco);

    const nom = document.createElement("div");
    nom.className = "jugador-nombre";
    nom.textContent = jug.nombre;
    div.appendChild(nom);

    const dor = document.createElement("span");
    dor.className = "jugador-dorsal";
    dor.textContent = `#${jug.dorsal}`;
    div.appendChild(dor);

    const rol = document.createElement("div");
    rol.className = "jugador-rol";
    rol.textContent = jug.rol;
    div.appendChild(rol);

    return div;
  }

  function renderCanchaYTabla() {
    if (filaDel) filaDel.innerHTML = "";
    if (filaZag) filaZag.innerHTML = "";
    if (tbodyEq) tbodyEq.innerHTML = "";

    state.equipoVnl.forEach((jug) => {
      const card = crearTarjetaJugador(jug);
      if (jug.zona === "delantera") {
        if (filaDel) filaDel.appendChild(card);
      } else {
        if (filaZag) filaZag.appendChild(card);
      }

      if (tbodyEq) {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td><strong>${jug.slot}</strong></td>
          <td>#${jug.dorsal}</td>
          <td>${jug.nombre}</td>
          <td>${jug.rol}</td>
          <td><code>${jug.foto}</code></td>
        `;
        tbodyEq.appendChild(tr);
      }
    });
  }

  const btnEditar = document.getElementById("btn-editar-equipo");
  const panelEditor = document.getElementById("panel-editor-equipo");
  const formCont = document.getElementById("formulario-integrantes-vnl");
  const btnGuardar = document.getElementById("btn-guardar-equipo");

  function construirEditor() {
    if (!formCont) return;
    formCont.innerHTML = "";
    state.equipoVnl.forEach((jug, idx) => {
      const box = document.createElement("div");
      box.className = "tarjeta";
      box.innerHTML = `
        <span class="etiqueta">${jug.slot}</span>
        <div class="campo">
          <label>Nombre</label>
          <input type="text" class="eq-nombre" data-idx="${idx}" value="${jug.nombre}">
        </div>
        <div class="grid-2" style="margin-bottom:0; gap:10px;">
          <div class="campo" style="margin-bottom:0;">
            <label>Dorsal</label>
            <input type="text" class="eq-dorsal" data-idx="${idx}" value="${jug.dorsal}">
          </div>
          <div class="campo" style="margin-bottom:0;">
            <label>Posicion / Rol</label>
            <input type="text" class="eq-rol" data-idx="${idx}" value="${jug.rol}">
          </div>
        </div>
        <div class="campo" style="margin-top:10px; margin-bottom:0;">
          <label>Ruta local de foto</label>
          <input type="text" class="eq-foto" data-idx="${idx}" value="${jug.foto}">
        </div>
      `;
      formCont.appendChild(box);
    });
  }

  if (btnEditar && panelEditor) {
    btnEditar.addEventListener("click", () => {
      panelEditor.classList.toggle("oculto");
      if (!panelEditor.classList.contains("oculto")) {
        construirEditor();
      }
    });
  }

  if (btnGuardar && formCont && panelEditor) {
    btnGuardar.addEventListener("click", () => {
      const nombres = formCont.querySelectorAll(".eq-nombre");
      const dorsales = formCont.querySelectorAll(".eq-dorsal");
      const roles = formCont.querySelectorAll(".eq-rol");
      const fotos = formCont.querySelectorAll(".eq-foto");

      nombres.forEach((inp, idx) => {
        if (!state.equipoVnl[idx]) return;
        state.equipoVnl[idx].nombre = inp.value.trim() || state.equipoVnl[idx].nombre;
        state.equipoVnl[idx].dorsal = dorsales[idx].value.trim() || state.equipoVnl[idx].dorsal;
        state.equipoVnl[idx].rol = roles[idx].value.trim() || state.equipoVnl[idx].rol;
        state.equipoVnl[idx].foto = fotos[idx].value.trim() || state.equipoVnl[idx].foto;
      });

      saveState(state);
      renderCanchaYTabla();
      panelEditor.classList.add("oculto");
    });
  }

  renderCanchaYTabla();
}

function initAdmin(state) {
  const tbodyProd = document.getElementById("tbody-productos-admin");
  const tbodyReg = document.getElementById("tbody-registros-admin");
  const formProd = document.getElementById("form-agregar-producto");
  if (!tbodyProd || !tbodyReg) return;

  function renderResumen() {
    const elReg = document.getElementById("total-registros");
    const elVen = document.getElementById("total-ventas");
    const elIng = document.getElementById("total-ingresos");

    let ventasTotales = 0;
    let ingresos = 0;
    state.productosCuotas.forEach((p) => {
      ventasTotales += Number(p.ventas || 0);
      ingresos += Number(p.ventas || 0) * Number(p.precio || 0);
    });

    if (elReg) elReg.textContent = String(state.registros.length);
    if (elVen) elVen.textContent = String(ventasTotales);
    if (elIng) elIng.textContent = `$${ingresos.toFixed(2)} MXN`;
  }

  function renderTablas() {
    tbodyProd.innerHTML = "";
    state.productosCuotas.forEach((p) => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${p.id}</td>
        <td><strong>${p.nombre}</strong></td>
        <td>${p.rol}</td>
        <td>$${Number(p.precio).toFixed(2)} MXN</td>
        <td>${p.cupo}</td>
        <td>${p.ventas}</td>
        <td>${p.descripcion}</td>
      `;
      tbodyProd.appendChild(tr);
    });

    tbodyReg.innerHTML = "";
    state.registros.forEach((r) => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${r.nombre}</td>
        <td>${r.correo}</td>
        <td>${r.rol}</td>
        <td>${r.detalle}</td>
        <td>${r.fecha}</td>
      `;
      tbodyReg.appendChild(tr);
    });

    renderResumen();
  }

  if (formProd) {
    formProd.addEventListener("submit", (e) => {
      e.preventDefault();
      const nombre = document.getElementById("nombre_producto").value.trim();
      const rol = document.getElementById("tipo_perfil").value;
      const precio = parseFloat(document.getElementById("precio_producto").value);
      const cupo = parseInt(document.getElementById("cupo_producto").value, 10);
      const descripcion = document.getElementById("desc_producto").value.trim() || "Producto o cuota de la academia.";

      if (!nombre || isNaN(precio) || precio <= 0) return;

      const maxId = state.productosCuotas.reduce((acc, item) => Math.max(acc, Number(item.id || 0)), 0);
      state.productosCuotas.push({
        id: maxId + 1,
        nombre,
        rol,
        precio,
        cupo: isNaN(cupo) ? 0 : Math.max(0, cupo),
        ventas: 0,
        descripcion
      });
      saveState(state);
      formProd.reset();
      renderTablas();
    });
  }

  renderTablas();
}

function arrancarAppKittys() {
  try {
    const state = loadState();
    renderStatusBar(state);
    initHome(state);
    initPrograma();
    initPonencias();
    initMemoria();
    initRegistro(state);
    initPagos(state);
    initEquipoOficial(state);
    initAdmin(state);
  } catch (err) {
    console.error("Error iniciando Proyecto Kittys:", err);
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", arrancarAppKittys);
} else {
  arrancarAppKittys();
}
