// JavaScript i thjeshte per filtrim, statistika, validim dhe lojtare

function filtroTabelen() {
    var teksti = document.getElementById("kutiaKerkimit").value.toLowerCase();
    var sporti = document.getElementById("filtriSportit").value;
    var statusi = document.getElementById("filtriStatusit").value;
    var tabela = document.getElementById("trupiTabeles");
    if (!tabela) return;

    var rreshtat = tabela.getElementsByTagName("tr");
    var teShfaqur = 0;

    for (var i = 0; i < rreshtat.length; i++) {
        var qelizat = rreshtat[i].getElementsByTagName("td");
        if (qelizat.length === 0) continue;

        var terreni = qelizat[1].textContent.toLowerCase();
        var sportiRreshtit = qelizat[2].textContent.trim();
        var data = qelizat[3].textContent.toLowerCase();
        var statusiRreshtit = qelizat[6].textContent.trim();
        var rezervuesi = qelizat[7].textContent.toLowerCase();

        var perputhetTeksti = (terreni + " " + data + " " + rezervuesi).indexOf(teksti) !== -1;
        var perputhetSporti = (sporti === "Te gjitha" || sportiRreshtit === sporti);
        var perputhetStatusi = (statusi === "Te gjitha" || statusiRreshtit === statusi);

        if (perputhetTeksti && perputhetSporti && perputhetStatusi) {
            rreshtat[i].style.display = "";
            teShfaqur = teShfaqur + 1;
        } else {
            rreshtat[i].style.display = "none";
        }
    }

    var mesazhiBosh = document.getElementById("mesazhiBosh");
    if (mesazhiBosh) {
        if (teShfaqur === 0) mesazhiBosh.classList.remove("fshehur");
        else mesazhiBosh.classList.add("fshehur");
    }
}

function llogaritStatistikat() {
    var tabela = document.getElementById("trupiTabeles");
    if (!tabela) return;

    var rreshtat = tabela.getElementsByTagName("tr");
    var gjithsej = 0;
    var teLira = 0;
    var teRezervuara = 0;
    var totali = 0;
    var shumaCmimeve = 0;

    for (var i = 0; i < rreshtat.length; i++) {
        var qelizat = rreshtat[i].getElementsByTagName("td");
        if (qelizat.length === 0) continue;

        gjithsej = gjithsej + 1;
        var cmimi = parseFloat(qelizat[5].textContent);
        var statusi = qelizat[6].textContent.trim();

        shumaCmimeve = shumaCmimeve + cmimi;
        if (statusi === "I lire") {
            teLira = teLira + 1;
        } else {
            teRezervuara = teRezervuara + 1;
            totali = totali + cmimi;
        }
    }

    var mesatarja = gjithsej > 0 ? (shumaCmimeve / gjithsej).toFixed(2) : 0;

    var elGjithsej = document.getElementById("statGjithsej");
    if (elGjithsej) {
        elGjithsej.textContent = gjithsej;
        document.getElementById("statTeLira").textContent = teLira;
        document.getElementById("statTeRezervuara").textContent = teRezervuara;
        document.getElementById("statTotali").textContent = totali + " €";
        document.getElementById("statMesatarja").textContent = "Mesatarja: " + mesatarja + " €";
    }
}

function validoFormularin() {
    var data = document.getElementById("fushaDates").value;
    var ora = document.getElementById("fushaOres").value;
    var statusi = document.getElementById("zgjedhStatusin").value;
    var rezervuesi = document.getElementById("fushaRezervuesit").value.trim();
    var gabimi = document.getElementById("gabimFormularit");
    gabimi.textContent = "";

    if (data === "" || ora === "") {
        gabimi.textContent = "Ju lutem plotësoni datën dhe orën!";
        return false;
    }
    if (statusi === "I rezervuar" && rezervuesi.length < 3) {
        gabimi.textContent = "Shkruani emrin e rezervuesit (së paku 3 shkronja)!";
        return false;
    }
    return true;
}

function rezervoMeEmrin(id) {
    var emri = prompt("Shkruani emrin dhe mbiemrin tuaj për rezervim:");
    if (emri === null) return;
    emri = emri.trim();
    if (emri.length < 3) {
        alert("Shkruani një emër me së paku 3 shkronja!");
        return;
    }
    window.location.href = "terminet.php?rezervo_id=" + id + "&emri=" + encodeURIComponent(emri);
}

var lojtaretEkipit = [];

function ngarkoLojtaret() {
    var lista = document.getElementById("listaLojtareve");
    if (!lista) return;
    var teRuajtur = localStorage.getItem("lojtaret_ekipit");
    if (teRuajtur !== null) lojtaretEkipit = JSON.parse(teRuajtur);
    shfaqLojtaret();
}

function shfaqLojtaret() {
    var lista = document.getElementById("listaLojtareve");
    if (!lista) return;
    lista.textContent = "";

    for (var i = 0; i < lojtaretEkipit.length; i++) {
        var li = document.createElement("li");
        var span = document.createElement("span");
        span.textContent = (i + 1) + ". " + lojtaretEkipit[i];

        var btnHiq = document.createElement("button");
        btnHiq.type = "button";
        btnHiq.className = "btn btn-kuq btn-vogel";
        btnHiq.textContent = "Hiq";
        btnHiq.setAttribute("data-idx", i);
        btnHiq.onclick = function() {
            var idx = Number(this.getAttribute("data-idx"));
            lojtaretEkipit.splice(idx, 1);
            localStorage.setItem("lojtaret_ekipit", JSON.stringify(lojtaretEkipit));
            shfaqLojtaret();
        };

        li.appendChild(span);
        li.appendChild(btnHiq);
        lista.appendChild(li);
    }
}

function shtoLojtar(e) {
    e.preventDefault();
    var input = document.getElementById("emriLojtaritInput");
    var gabimi = document.getElementById("gabimLojtari");
    var emri = input.value.trim();
    gabimi.textContent = "";

    if (emri.length < 2) {
        gabimi.textContent = "Shkruani emrin e lojtarit!";
        return;
    }

    lojtaretEkipit.push(emri);
    localStorage.setItem("lojtaret_ekipit", JSON.stringify(lojtaretEkipit));
    input.value = "";
    shfaqLojtaret();
}

window.onload = function() {
    var kutiaKerkimit = document.getElementById("kutiaKerkimit");
    var filtriSportit = document.getElementById("filtriSportit");
    var filtriStatusit = document.getElementById("filtriStatusit");
    var formulari = document.getElementById("formulariTerminit");
    var formulariLojtarit = document.getElementById("formulariLojtarit");

    if (kutiaKerkimit) kutiaKerkimit.oninput = filtroTabelen;
    if (filtriSportit) filtriSportit.onchange = filtroTabelen;
    if (filtriStatusit) filtriStatusit.onchange = filtroTabelen;
    if (formulari) formulari.onsubmit = validoFormularin;
    if (formulariLojtarit) formulariLojtarit.onsubmit = shtoLojtar;

    llogaritStatistikat();
    ngarkoLojtaret();
};
