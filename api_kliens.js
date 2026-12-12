const API_URL = 'api.php';

async function apiKeres(eroforras, { method = 'GET', id = null, body = null } = {}) {
    const params = new URLSearchParams({ eroforras });
    if (id !== null && id !== undefined) {
        params.set('id', String(id));
    }

    const opciok = {
        method,
        credentials: 'same-origin',
        headers: {}
    };

    if (body !== null) {
        opciok.headers['Content-Type'] = 'application/json; charset=utf-8';
        opciok.body = JSON.stringify(body);
    }

    const valasz = await fetch(`${API_URL}?${params.toString()}`, opciok);

    if (valasz.status === 204) {
        return null;
    }

    let adat = null;
    const szoveg = await valasz.text();
    if (szoveg) {
        try {
            adat = JSON.parse(szoveg);
        } catch {
            throw new Error('Érvénytelen JSON válasz érkezett a szervertől.');
        }
    }

    if (!valasz.ok) {
        throw new Error(adat?.hiba || `HTTP hiba (${valasz.status})`);
    }

    return adat;
}

function uzenetMutat(elem, szoveg, hibaE = false) {
    if (!elem) return;
    elem.textContent = szoveg;
    elem.style.display = szoveg ? 'block' : 'none';
    elem.style.color = hibaE ? '#b91c1c' : '#15803d';
}

function elemEscape(szoveg) {
    const div = document.createElement('div');
    div.textContent = String(szoveg ?? '');
    return div.innerHTML;
}

async function bevasarlolistaBetolt() {
    const listaEl = document.getElementById('bevasarlolista-elemek');
    const uzenetEl = document.getElementById('bevasarlolista-uzenet');
    if (!listaEl) return;

    uzenetMutat(uzenetEl, '');

    try {
        const tetelek = await apiKeres('bevasarlolista', { method: 'GET' });

        if (!Array.isArray(tetelek) || tetelek.length === 0) {
            listaEl.innerHTML = '<li class="ures-lista">A bevásárlólista jelenleg üres.</li>';
            return;
        }

        listaEl.innerHTML = tetelek.map((tetel) => {
            const pipalva = Number(tetel.pipalva) === 1;
            const mennyiseg = Number(tetel.mennyiseg) || 1;
            const egyseg = elemEscape(tetel.egyseg || 'db');
            const nev = elemEscape(tetel.nev);

            return `
                <li class="bevasarlo-tetel ${pipalva ? 'pipalva' : ''}" data-id="${Number(tetel.id)}">
                    <label class="tetel-bal">
                        <input type="checkbox" class="tetel-pipa" ${pipalva ? 'checked' : ''}>
                        <span class="tetel-nev">${nev}</span>
                        <span class="tetel-mennyiseg">${mennyiseg} ${egyseg}</span>
                    </label>
                    <button type="button" class="tetel-torles" aria-label="Tétel törlése">Törlés</button>
                </li>
            `;
        }).join('');
    } catch (err) {
        uzenetMutat(uzenetEl, err.message || 'Nem sikerült betölteni a bevásárlólistát.', true);
    }
}

function bevasarlolistaInicializal() {
    const urlap = document.getElementById('bevasarlolista-urlap');
    const listaEl = document.getElementById('bevasarlolista-elemek');
    const uzenetEl = document.getElementById('bevasarlolista-uzenet');

    if (!urlap || !listaEl) return;

    urlap.addEventListener('submit', async (e) => {
        e.preventDefault();
        uzenetMutat(uzenetEl, '');

        const nevInput = document.getElementById('tetel-nev');
        const mennyisegInput = document.getElementById('tetel-mennyiseg');
        const egysegInput = document.getElementById('tetel-egyseg');

        const nev = nevInput ? nevInput.value.trim() : '';
        const mennyiseg = mennyisegInput ? parseFloat(mennyisegInput.value) : 1;
        const egyseg = egysegInput ? egysegInput.value.trim() : 'db';

        if (!nev) {
            uzenetMutat(uzenetEl, 'Add meg a tétel nevét!', true);
            nevInput?.focus();
            return;
        }

        try {
            await apiKeres('bevasarlolista', {
                method: 'POST',
                body: {
                    nev,
                    mennyiseg: Number.isFinite(mennyiseg) && mennyiseg > 0 ? mennyiseg : 1,
                    egyseg: egyseg || 'db'
                }
            });

            if (nevInput) nevInput.value = '';
            if (mennyisegInput) mennyisegInput.value = '1';
            nevInput?.focus();

            uzenetMutat(uzenetEl, 'Tétel hozzáadva.', false);
            await bevasarlolistaBetolt();
        } catch (err) {
            uzenetMutat(uzenetEl, err.message || 'Hiba a tétel hozzáadásakor.', true);
        }
    });

    listaEl.addEventListener('change', async (e) => {
        const pipa = e.target.closest('.tetel-pipa');
        if (!pipa) return;

        const li = pipa.closest('.bevasarlo-tetel');
        const id = li ? Number(li.dataset.id) : 0;
        if (!id) return;

        try {
            await apiKeres('bevasarlolista', { method: 'PUT', id });
            await bevasarlolistaBetolt();
        } catch (err) {
            pipa.checked = !pipa.checked;
            uzenetMutat(uzenetEl, err.message || 'Nem sikerült frissíteni a státuszt.', true);
        }
    });

    listaEl.addEventListener('click', async (e) => {
        const torlesGomb = e.target.closest('.tetel-torles');
        if (!torlesGomb) return;

        const li = torlesGomb.closest('.bevasarlo-tetel');
        const id = li ? Number(li.dataset.id) : 0;
        if (!id) return;

        try {
            await apiKeres('bevasarlolista', { method: 'DELETE', id });
            await bevasarlolistaBetolt();
        } catch (err) {
            uzenetMutat(uzenetEl, err.message || 'Nem sikerült törölni a tételt.', true);
        }
    });

    bevasarlolistaBetolt();
}

document.addEventListener('DOMContentLoaded', bevasarlolistaInicializal);