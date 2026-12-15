(() => {
if (window.__pangankuRevenueMounted) return;
window.__pangankuRevenueMounted = true;
const initialized = new WeakSet();
const handlers = new WeakMap();
function initRevenue(root) {
    if (initialized.has(root)) return;
    const data = JSON.parse(root.dataset.revenue);
    const sales = root.id === 'salesChart';
    const card = root.closest('section');
    if (!card) return;
    const canvas = root.querySelector('.revenue-canvas');
    const tip = root.querySelector('.revenue-tooltip');
    if (!canvas || !tip) return;
    const money = n => 'Rp' + Number(n).toLocaleString('id-ID', {maximumFractionDigits: 0});
    const ns = 'http://www.w3.org/2000/svg';
    function draw(period = 7) {
        const series = sales ? data.periods[period] : data.monthly;
        const points = series.points;
        const w = Math.round(canvas.getBoundingClientRect().width);
        if (w < 100 || !points.length) return;
        const h = Math.round(canvas.getBoundingClientRect().height) || 220;
        const left = Math.min(w * .36, Math.max(66, money(Math.max(4, ...points.map(p => Number(p.value)))).length * 7 + 12)), right = Math.max(left + 1, w - 26), top = 16, bottom = h - 30;
        const peak = Math.max(4, ...points.map(p => Number(p.value)));
        const step = Math.max(1, Math.pow(10, Math.floor(Math.log10(peak / 4))));
        const max = Math.ceil(peak / (4 * step)) * 4 * step;
        const x = i => sales ? left + i * (right-left)/(points.length-1) : left + (i+.5)*(right-left)/points.length;
        const y = v => bottom - v/max*(bottom-top);
        const svg = document.createElementNS(ns, 'svg');
        svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
        svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
        svg.setAttribute('role', 'img');
        svg.setAttribute('aria-label', 'Grafik pendapatan ' + (sales ? period+' hari' : '6 bulan'));
        function add(tag, attrs, text) {
            const el = document.createElementNS(ns, tag);
            Object.entries(attrs).forEach(([k,v]) => el.setAttribute(k,v));
            if (text !== undefined) el.textContent = text;
            svg.append(el); return el;
        }
        for (let i=0;i<=4;i++) {
            const v=max*i/4, yy=y(v);
            add('line',{x1:left,x2:right,y1:yy,y2:yy,class:'rev-grid'});
            add('text',{x:left-8,y:yy+4,'text-anchor':'end',class:'rev-label'},money(v));
        }
        const stride = Math.max(1, Math.ceil(points.length / Math.max(2, Math.floor((right-left)/52))));
        points.forEach((p,i) => {
            if (i % stride === 0 || (i===points.length-1 && i%stride>stride/2)) add('text',{x:x(i),y:h-8,'text-anchor':'middle',class:'rev-label'},p.label);
        });
        if (sales) {
            const path = points.map((p,i)=>`${x(i)},${y(p.value)}`).join(' ');
            add('polygon',{points:`${x(0)},${bottom} ${path} ${x(points.length-1)},${bottom}`,class:'rev-area'});
            add('polyline',{points:path,class:'rev-line'});
        }
        points.forEach((p,i) => {
            const bw=Math.min(46,(right-left)/points.length*.55);
            if (!sales) add('rect',{x:x(i)-bw/2,y:y(p.value),width:bw,height:bottom-y(p.value),rx:5,class:'rev-bar'});
            else if (points.length <= 14 || p.value > 0) add('circle',{cx:x(i),cy:y(p.value),r:3.5,class:'rev-dot'});
            const hit=add('rect',{x:x(i)-((right-left)/Math.max(1,points.length-1)/2),y:top,width:((right-left)/Math.max(1,points.length-1)),height:bottom-top+12,fill:'transparent',tabindex:0,'aria-label':p.date+' '+money(p.value)});
            const show=()=>{tip.textContent=p.date+' · '+money(p.value);tip.hidden=false;tip.style.left=Math.max(0,Math.min(w-170,x(i)-70))+'px';tip.style.top=Math.max(0,y(p.value)-40)+'px';};
            hit.addEventListener('pointerenter',show);hit.addEventListener('focus',show);hit.addEventListener('click',show);
            hit.addEventListener('pointerleave',()=>tip.hidden=true);hit.addEventListener('blur',()=>tip.hidden=true);
        });
        canvas.replaceChildren(svg); tip.hidden=true;
        const empty = root.querySelector('.revenue-empty');
        if (empty) empty.hidden = points.some(p=>Number(p.value)!==0);
        if(sales){
            card.querySelector('.chart-value').textContent=money(series.total);
            const trend=card.querySelector('.trend');
            trend.className='trend '+(series.change===null?'is-neutral':series.change>=0?'is-up':'is-down');
            trend.textContent=series.change===null?'Tidak ada pembanding':`${series.change>=0?'+':''}${series.change.toLocaleString('id-ID',{maximumFractionDigits:1})}%`;
            card.querySelectorAll('[data-revenue-period]').forEach(b=>{const active=Number(b.dataset.revenuePeriod)===period;b.classList.toggle('is-active',active);b.setAttribute('aria-pressed',String(active));});
        }
    }
    let period=Number(card.querySelector('[data-revenue-period][aria-pressed="true"]')?.dataset.revenuePeriod || 7);
    handlers.set(root, next => {
        if (!sales || !data.periods[next]) return;
        period = next;
        draw(period);
    });
    draw(period);
    initialized.add(root);
    let width=canvas.clientWidth, height=canvas.clientHeight;
    if (typeof ResizeObserver !== 'undefined') {
        const observer = new ResizeObserver(()=>{if (!root.isConnected) { observer.disconnect(); return; } if(canvas.clientWidth!==width || canvas.clientHeight!==height){width=canvas.clientWidth;height=canvas.clientHeight;draw(period);}});
        observer.observe(canvas);
    }
}

function mountRevenue() {
    document.querySelectorAll('#salesChart, #financeChart').forEach(root => {
        try { initRevenue(root); } catch (error) { console.error('Grafik pendapatan:', error); }
    });
}
document.addEventListener('click', event => {
    const button = event.target.closest?.('[data-revenue-period]');
    if (!button) return;
    const root = button.closest('section')?.querySelector('#salesChart');
    if (!root) return;
    event.preventDefault();
    event.stopPropagation();
    try {
        if (!initialized.has(root)) initRevenue(root);
        handlers.get(root)?.(Number(button.dataset.revenuePeriod));
    } catch (error) { console.error('Filter pendapatan:', error); }
}, true);
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mountRevenue, {once:true});
else mountRevenue();
new MutationObserver(mountRevenue).observe(document.documentElement, {childList:true, subtree:true});

})();
