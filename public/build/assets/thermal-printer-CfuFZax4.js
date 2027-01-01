import{n as e}from"./variant-utils-DXp-W0BG.js";function t(e){return e?String(e).replace(/&/g,`&amp;`).replace(/</g,`&lt;`).replace(/>/g,`&gt;`).replace(/"/g,`&quot;`).replace(/'/g,`&#039;`):``}function n(t){if(!t)return``;let n=t.replace(/\s*\(1\s*kg\s*custom[^)]*\)/gi,``).trim();return e(n)?``:n}function r(e){if(e.bundle_name&&e.bundle_name.trim())return e.bundle_name.trim();if(e.custom_notes){let t=e.custom_notes.match(/^Bundling:\s*(.+?)(?:\s*\(Diskon:.*\))?$/i);if(t&&t[1])return t[1].trim()}return null}function i(e){let t=[],n=new Map;for(let i of e){let e=r(i);if(!e){t.push({type:`single`,item:i});continue}let a=i.bundle_id?`id:${i.bundle_id}`:`name:${e}`,o=i.bundle_unit_qty&&i.bundle_unit_qty>0?i.bundle_unit_qty:1,s=Math.max(1,Math.round(i.quantity/o)),c=i.price*i.quantity,l=i.subtotal??Math.max(0,c-(i.discount_amount||0)),u=i.price*o,d=Math.round(l/s),f=n.get(a);if(f!==void 0){let e=t[f];e.type===`bundle`&&(e.totalNormal+=c,e.totalDiscounted+=l,e.items.push({product_name:i.product_name,variant_label:i.variant_label,unit_qty:o,normal_line_price:u,discounted_line_price:d}))}else n.set(a,t.length),t.push({type:`bundle`,bundleName:e,bundleQty:s,image:i.image,totalNormal:c,totalDiscounted:l,items:[{product_name:i.product_name,variant_label:i.variant_label,unit_qty:o,normal_line_price:u,discounted_line_price:d}]})}return t}function a(e){let t=0,n=0,r=0,i=!1,a=``,o=0;for(let s of e){if(!s.custom_notes)continue;let e=s.custom_notes.match(/Total:\s*Rp\s*([\d.]+)\s*\|\s*DP\s*\(([^)]+)\):\s*Rp\s*([\d.]+)\s*\|\s*Sisa:\s*Rp\s*([\d.]+)/i);if(e){i=!0,o++;let s=e=>Number(e.replace(/\./g,``))||0;t+=s(e[1]),a=e[2],n+=s(e[3]),r+=s(e[4])}}if(!i)return null;let s=t>0?n/t*100:0,c=o===1&&a?a:`${Number.isInteger(s)?s:s.toFixed(1).replace(/\.0$/,``)}%`;return{totalFull:t,dpPaid:n,dpRemaining:r,dpPercentLabel:c}}function o(e,r={}){let o=(r.paper_width||`80mm`)===`80mm`||r.custom_paper_width_mm&&r.custom_paper_width_mm>=75,c=o?`11px`:`9.5px`,l=o?`14px`:`12px`,u=o?`14px`:`12px`,d=r.font_family||`sans-serif`,f=`system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Plus Jakarta Sans', Helvetica, Arial, sans-serif`;d===`consolas`||d===`monospace`?f=`'Consolas', 'Courier New', monospace`:d===`courier`?f=`'Courier New', Courier, monospace`:d===`roboto-mono`&&(f=`'Roboto Mono', monospace`);let p=i(e.items).map(e=>{if(e.type===`bundle`){let r=e.items.map((e,r)=>{let i=n(e.variant_label),a=!!i;return`
                            <tr>
                                <td colspan="2" style="padding-left: 6px; padding-top: 2px; font-size: 9.5px; color: #555; font-weight: 700;">
                                    ITEM ${r+1}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding-left: 6px; font-size: ${c}; color: #111;">
                                    ${t(e.product_name)}${a?` (${t(i)})`:``}
                                </td>
                                <td style="text-align: right; white-space: nowrap; font-weight: 700; font-size: ${c}; color: #000;">
                                    ${e.unit_qty}x Rp ${s(e.discounted_line_price)}
                                </td>
                            </tr>
                        `}).join(``);return`
                    <tr>
                        <td colspan="2" style="font-weight: 800; padding-top: 5px; font-size: ${c}; color: #000;">
                            ${t(e.bundleName)}
                        </td>
                    </tr>
                    ${r}
                    <tr>
                        <td style="font-weight: 700; padding-top: 3px; padding-bottom: 5px; font-size: ${c}; color: #000; border-bottom: 1px dashed #ccc;">
                            Total Harga Paket (${e.bundleQty}x)
                        </td>
                        <td style="text-align: right; font-weight: 800; padding-top: 3px; padding-bottom: 5px; white-space: nowrap; font-size: ${c}; color: #000; border-bottom: 1px dashed #ccc;">
                            Rp ${s(e.totalDiscounted)}
                        </td>
                    </tr>
                `}let r=e.item,i=n(r.variant_label),a=i?` (${t(i)})`:``;return`
            <tr>
                <td colspan="2" style="font-weight: 700; padding-top: 7px; font-size: ${c}; color: #000; line-height: 1.45; letter-spacing: 0.015em;">
                    ${t(r.product_name)}${a}
                </td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 4px; padding-bottom: 7px; font-size: ${c}; color: #222; line-height: 1.45;">
                    ${r.quantity} x Rp ${s(r.price)}
                </td>
                <td style="text-align: right; font-weight: 700; padding-bottom: 7px; white-space: nowrap; font-size: ${c}; color: #000; font-variant-numeric: tabular-nums; line-height: 1.45;">
                    Rp ${s(r.subtotal)}
                </td>
            </tr>
            ${r.custom_notes&&!/^Bundling:/i.test(r.custom_notes)?`
            <tr>
                <td colspan="2" style="padding-left: 6px; padding-bottom: 6px; font-size: 10px; color: #333; line-height: 1.45;">
                    ${t(r.custom_notes)}
                </td>
            </tr>
            `:``}
            ${Array.isArray(r.serial_numbers)&&r.serial_numbers.length>0?`
            <tr>
                <td colspan="2" style="padding-left: 6px; padding-bottom: 6px; font-size: 10px; font-weight: 600; color: #111; line-height: 1.45;">
                    S/N: ${t(r.serial_numbers.join(`, `))}
                </td>
            </tr>
            `:``}
        `}).join(``);return`
    <div class="sanubari-receipt-body" style="width: 100%; box-sizing: border-box; color: #000000; font-family: ${f}; font-variant-numeric: tabular-nums; -webkit-font-smoothing: antialiased;">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 12px; padding-top: 4px;">
            ${r.show_logo===!1?``:`<div style="font-weight: 900; font-size: ${l}; letter-spacing: 1.2px; text-transform: uppercase; margin-bottom: 2px;">ALAT KOPI MALANG</div>`}
            <div style="font-size: ${l}; font-weight: 900; text-transform: uppercase; letter-spacing: 0.6px; line-height: 1.4;">
                ${t(e.store_name||`Alat Kopi Malang`)}
            </div>
            ${e.tagline?`<div style="font-size: 10.5px; font-style: italic; color: #333; margin-top: 3px; line-height: 1.4;">${t(e.tagline)}</div>`:``}
            ${e.address?`<div style="font-size: 10px; line-height: 1.45; color: #333; margin-top: 4px;">${t(e.address)}</div>`:``}
            ${e.phone?`<div style="font-size: 10px; color: #333; margin-top: 3px; line-height: 1.4;">WA: ${t(e.phone)}</div>`:``}
        </div>

        <div style="border-bottom: 1.5px dashed #000000; margin: 10px 0;"></div>

        <!-- Refund Notice -->
        ${e.is_refund?`
            <div style="text-align: center; font-weight: 900; font-size: ${c}; margin: 4px 0;">
                *** BUKTI REFUND / RETUR ***<br>
                <span style="font-size: 9.5px;">Alasan: ${t(e.refund_reason||`Pengembalian Kasir`)}</span>
            </div>
            <div style="border-bottom: 1px dashed #000000; margin: 4px 0;"></div>
        `:``}

        <!-- Order Meta -->
        <table style="width: 100%; font-size: 10px; border-collapse: collapse; margin-bottom: 4px; color: #000; font-variant-numeric: tabular-nums;">
            <tr>
                <td style="text-align: left; font-weight: 800;">No: #${t(e.order_number)}</td>
                <td style="text-align: right; white-space: nowrap; font-weight: 500;">${t(e.date)}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Kasir: ${t(e.cashier_name)}</td>
                <td style="text-align: right; white-space: nowrap;">
                    ${e.customer_name&&e.customer_name!==`Pelanggan Kasir`?t(e.customer_name):``}
                </td>
            </tr>
            ${e.customer_address&&e.customer_address!==`Toko Fisik / POS Kasir`?`
            <tr>
                <td colspan="2" style="text-align: left; font-size: 9px; padding-top: 2px;">
                    Alamat: ${t(e.customer_address)}
                </td>
            </tr>
            `:``}
        </table>

        <div style="border-bottom: 1px dashed #000000; margin: 6px 0;"></div>

        <!-- Items -->
        <table style="width: 100%; border-collapse: collapse; color: #000;">
            ${p}
        </table>

        <div style="border-bottom: 1px dashed #000000; margin: 6px 0;"></div>

        <!-- Totals -->
        <table style="width: 100%; font-size: ${c}; border-collapse: collapse; color: #000; font-variant-numeric: tabular-nums;">
            ${(()=>{let n=a(e.items);return n?`
            <tr>
                <td style="text-align: left; padding: 2px 0;">Total Pesanan (Full)</td>
                <td style="text-align: right; white-space: nowrap; font-weight: 700;">Rp ${s(n.totalFull)}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 2px 0; font-weight: 700;">DP Dibayar (${t(n.dpPercentLabel)})</td>
                <td style="text-align: right; white-space: nowrap; font-weight: 700;">Rp ${s(n.dpPaid)}</td>
            </tr>
            <tr style="border-bottom: 1px dashed #999;">
                <td style="text-align: left; padding: 2px 0 4px; font-weight: 700;">Sisa Pelunasan</td>
                <td style="text-align: right; white-space: nowrap; font-weight: 700; padding-bottom: 4px;">Rp ${s(n.dpRemaining)}</td>
            </tr>
            `:``})()}
            <tr>
                <td style="text-align: left; padding: 2px 0;">Subtotal</td>
                <td style="text-align: right; white-space: nowrap; font-weight: 700;">Rp ${s(e.subtotal)}</td>
            </tr>
            ${e.discount_amount>0?`
            <tr>
                <td style="text-align: left; padding: 2px 0; font-weight: 700;">Diskon</td>
                <td style="text-align: right; font-weight: 700; white-space: nowrap;">-Rp ${s(e.discount_amount)}</td>
            </tr>
            `:``}
            ${e.shipping_cost&&e.shipping_cost>0?`
            <tr>
                <td style="text-align: left; padding: 2px 0;">Ongkir (${t(e.shipping_courier||`Kurir`)})</td>
                <td style="text-align: right; white-space: nowrap;">Rp ${s(e.shipping_cost)}</td>
            </tr>
            `:``}
            <tr style="border-top: 1.5px dashed #000000;">
                <td style="text-align: left; font-weight: 900; font-size: ${u}; padding: 8px 0;">TOTAL</td>
                <td style="text-align: right; font-weight: 900; font-size: ${u}; padding: 8px 0; white-space: nowrap;">
                    Rp ${s(e.total_amount)}
                </td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3.5px 0;">Metode Bayar</td>
                <td style="text-align: right; font-weight: 700; text-transform: uppercase; padding: 3.5px 0;">
                    ${t(e.payment_method_label)}
                </td>
            </tr>
            ${e.split_payment?`
            <tr>
                <td style="text-align: left; padding: 3.5px 0;">Bayar Tunai</td>
                <td style="text-align: right; white-space: nowrap; padding: 3.5px 0;">Rp ${s(e.split_payment.cash_amount)}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3.5px 0;">Bayar ${e.split_payment.non_cash_method===`qris`?`QRIS`:e.split_payment.non_cash_method===`debit`?`Debit/EDC`:`Transfer`}</td>
                <td style="text-align: right; white-space: nowrap; padding: 3.5px 0;">Rp ${s(e.split_payment.non_cash_amount)}</td>
            </tr>
            `:e.cash_tendered&&e.cash_tendered>0?`
            <tr>
                <td style="text-align: left; padding: 3.5px 0;">Tunai Diterima</td>
                <td style="text-align: right; white-space: nowrap; padding: 3.5px 0;">Rp ${s(e.cash_tendered)}</td>
            </tr>
            <tr>
                <td style="text-align: left; padding: 3.5px 0; font-weight: 700;">Kembalian</td>
                <td style="text-align: right; font-weight: 700; white-space: nowrap; padding: 3.5px 0;">Rp ${s(e.cash_change||0)}</td>
            </tr>
            `:``}
        </table>

        <div style="border-bottom: 1.5px dashed #000000; margin: 10px 0;"></div>

        <!-- Footer -->
        <div style="text-align: center; font-size: 10px; margin-top: 12px; padding-bottom: 24px; line-height: 1.55; letter-spacing: 0.015em; color: #000;">
            ${e.footer_note?e.footer_note.split(`
`).map(e=>`<div>${t(e)}</div>`).join(``):`<div>Terima kasih atas pesanannya</div>`}
            ${e.instagram?`<div style="margin-top: 3px; font-weight: 800; letter-spacing: 0.2px;">IG: ${t(e.instagram)}</div>`:``}
        </div>
    </div>
    `}function s(e){let t=typeof e==`number`&&!isNaN(e)?e:0;return new Intl.NumberFormat(`id-ID`).format(t)}function c(e,t){if(e.length>=t)return e.substring(0,t);let n=Math.floor((t-e.length)/2),r=t-e.length-n;return` `.repeat(n)+e+` `.repeat(r)}function l(e,t,n){let r=Math.max(1,n-e.length-t.length);return e+` `.repeat(r)+t}function u(e,t=`58mm`){let r=typeof t==`string`?{paper_width:t}:t||{},o=r.paper_width||`58mm`,u=o===`custom`,d=Number(r.receipt_columns)||(u?Number(r.custom_receipt_columns)||40:o===`80mm`?Number(r.receipt_columns_80mm)||44:Number(r.receipt_columns_58mm)||32),f=Number(r.max_item_name_length)||(d>=44?Math.min(d-12,34):d>=38?26:Math.min(d-10,22)),p=r.show_logo??!0,m=Number(r.margin_feed_lines)??2,h=`-`.repeat(d),g=`=`.repeat(d),_=[];p&&_.push(c(`*** ALAT KOPI MALANG ***`,d)),_.push(c(e.store_name.toUpperCase(),d)),e.tagline&&_.push(c(e.tagline,d)),e.address&&_.push(c(e.address,d)),e.phone&&_.push(c(`WA: ${e.phone}`,d)),_.push(g),e.is_refund&&(_.push(c(`*** BUKTI REFUND / RETUR ***`,d)),_.push(c(`DANA TELAH DIKEMBALIKAN`,d)),e.refund_reason&&_.push(l(`Alasan: ${e.refund_reason}`,``,d)),_.push(g)),_.push(l(`No: #${e.order_number}`,``,d)),_.push(l(`Tgl: ${e.date}`,`Kasir: ${e.cashier_name}`,d)),e.customer_name&&e.customer_name!==`Pelanggan Kasir`&&_.push(l(`Pelanggan: ${e.customer_name}`,``,d)),e.customer_phone&&e.customer_phone!==`-`&&_.push(l(`Telp/WA: ${e.customer_phone}`,``,d)),e.customer_address&&e.customer_address!==`Toko Fisik / POS Kasir`&&_.push(`Alamat: ${e.customer_address}`),_.push(h);for(let t of i(e.items)){if(t.type===`bundle`){_.push(t.bundleName.substring(0,d)),t.items.forEach((e,t)=>{let r=n(e.variant_label),i=r&&r!==`Standard`&&r!==`Standar`;_.push(`  ITEM ${t+1}: ${e.product_name}${i?` (${r})`:``}`.substring(0,d)),_.push(l(`    ${e.unit_qty}x`,s(e.discounted_line_price),d))}),_.push(l(`Total Paket (${t.bundleQty}x)`,s(t.totalDiscounted),d));continue}let e=t.item,r=n(e.variant_label),i=r?`${e.product_name} (${r})`:e.product_name,a=Math.min(f,d);if(i.length<=a)_.push(i);else{let e=i;for(;e.length>0;){if(e.length<=a){_.push(e);break}let t=e.lastIndexOf(` `,a);t<=0&&(t=a),_.push(e.substring(0,t)),e=e.substring(t).trim()}}let o=`  ${e.quantity}x ${s(e.price)}`,c=s(e.subtotal);if(_.push(l(o,c,d)),e.custom_notes&&!/^Bundling:/i.test(e.custom_notes)){let t=e.custom_notes.trim(),n=Math.max(12,d-2);for(;t.length>0;){if(t.length<=n){_.push(`  ${t}`);break}let e=t.lastIndexOf(` `,n);e<=0&&(e=n),_.push(`  ${t.substring(0,e)}`),t=t.substring(e).trim()}}Array.isArray(e.serial_numbers)&&e.serial_numbers.length>0&&_.push(`  S/N: ${e.serial_numbers.join(`, `)}`)}_.push(h);let v=a(e.items);if(v&&(_.push(l(`Total Pesanan`,`Rp ${s(v.totalFull)}`,d)),_.push(l(`DP (${v.dpPercentLabel})`,`Rp ${s(v.dpPaid)}`,d)),_.push(l(`Sisa Pelunasan`,`Rp ${s(v.dpRemaining)}`,d)),_.push(h)),_.push(l(`Subtotal`,`Rp ${s(e.subtotal)}`,d)),e.discount_amount>0&&_.push(l(`Diskon`,`-Rp ${s(e.discount_amount)}`,d)),e.shipping_cost&&e.shipping_cost>0){let t=e.shipping_courier?` (${e.shipping_courier})`:``;_.push(l(`Ongkir${t}`,`Rp ${s(e.shipping_cost)}`,d))}if(_.push(l(`TOTAL`,`Rp ${s(e.total_amount)}`,d)),_.push(h),e.is_refund&&(_.push(l(`TOTAL REFUND`,`Rp ${s(e.refund_amount||e.total_amount)}`,d)),_.push(l(`Status Kasir`,`SUDAH DI-REFUND`,d)),_.push(h)),_.push(l(`Metode Bayar`,e.payment_method_label,d)),e.split_payment){let t=e.split_payment.non_cash_method===`qris`?`Bayar QRIS`:e.split_payment.non_cash_method===`debit`?`Bayar Debit`:`Bayar Transfer`;_.push(l(`Bayar Tunai`,`Rp ${s(e.split_payment.cash_amount)}`,d)),_.push(l(t,`Rp ${s(e.split_payment.non_cash_amount)}`,d))}else e.cash_tendered&&e.cash_tendered>0&&(_.push(l(`Bayar Tunai`,`Rp ${s(e.cash_tendered)}`,d)),_.push(l(`Kembalian`,`Rp ${s(e.cash_change||0)}`,d)));_.push(g),e.footer_note&&e.footer_note.split(`
`).forEach(e=>_.push(c(e,d))),e.instagram&&_.push(c(`IG: ${e.instagram}`,d));for(let e=0;e<m;e++)_.push(``);return _.join(`
`)}function d(e,t=!1,n=`58mm`){let r=new TextEncoder().encode(e+`


`),i=new Uint8Array([27,64]),a=t?new Uint8Array([27,112,0,25,250]):new Uint8Array([]),o=n===`80mm`?new Uint8Array([29,86,0]):new Uint8Array([]),s=new Uint8Array(i.length+a.length+r.length+o.length),c=0;return s.set(i,c),c+=i.length,a.length>0&&(s.set(a,c),c+=a.length),s.set(r,c),c+=r.length,o.length>0&&(s.set(o,c),c+=o.length),s}function f(e,t,n=1,r=!1,i=`58mm`,a){if(typeof window>`u`||typeof document>`u`)return;let o=window.electronAPI;if(o&&typeof o.printReceipt==`function`){(async()=>{let n=`sanubari-pos-direct-print-root`,r=`sanubari-pos-direct-print-style`,s=document.getElementById(n);s&&s.parentNode&&s.parentNode.removeChild(s);let c=document.getElementById(r);c&&c.parentNode&&c.parentNode.removeChild(c);let l=i===`custom`||a?.paper_width===`custom`,u=Math.max(30,Math.min(120,Number(a?.custom_paper_width_mm)||58)),d=Math.max(20,Math.min(u,Number(a?.custom_printable_width_mm)||u-4)),f=l?`${d}mm`:i===`80mm`?a?.custom_printable_width_mm?`${a.custom_printable_width_mm}mm`:`72mm`:`48mm`,p=l?`${u}mm auto`:i===`80mm`?`80mm auto`:`58mm auto`,m=i===`80mm`||l&&u>=75?`12px`:`10.5px`,h=a?.font_family||`sans-serif`,g=`system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Plus Jakarta Sans', sans-serif`;h===`courier`?g=`'Courier New', Courier, monospace`:h===`consolas`||h===`monospace`?g=`'Consolas', 'Courier New', monospace`:h===`roboto-mono`&&(g=`'Roboto Mono', monospace`);let _=document.createElement(`style`);_.id=r,_.textContent=`
                @media screen {
                    #${n} {
                        display: none !important;
                    }
                }
                @media print {
                    @page {
                        size: ${p};
                        margin: 0 !important;
                    }
                    html, body {
                        margin: 0 !important;
                        padding: 0 !important;
                        background: #ffffff !important;
                        color: #000000 !important;
                        width: 100% !important;
                        height: auto !important;
                        min-height: 0 !important;
                        overflow: visible !important;
                    }
                    body > *:not(#${n}) {
                        display: none !important;
                    }
                    #${n} {
                        display: block !important;
                        position: static !important;
                        width: ${f} !important;
                        margin: 0 !important;
                        padding: 1mm !important;
                        box-sizing: border-box !important;
                        font-family: ${g} !important;
                        font-variant-numeric: tabular-nums !important;
                        font-size: ${m} !important;
                        line-height: 1.55 !important;
                        letter-spacing: 0.015em !important;
                        color: #000000 !important;
                        background: #ffffff !important;
                        visibility: visible !important;
                        -webkit-font-smoothing: antialiased !important;
                        -moz-osx-font-smoothing: grayscale !important;
                        text-rendering: geometricPrecision !important;
                    }
                    #${n} pre {
                        margin: 0 !important;
                        white-space: pre !important;
                        overflow: hidden !important;
                        word-break: normal !important;
                        font-family: inherit !important;
                        font-size: inherit !important;
                        color: #000000 !important;
                    }
                    #${n} table {
                        border-collapse: collapse !important;
                        color: #000000 !important;
                    }
                }
            `,document.head.appendChild(_);let v=e.match(/<body[^>]*>([\s\S]*?)<\/body>/i),y=v?v[1]:`<pre>${(t||``).replace(/</g,`&lt;`).replace(/>/g,`&gt;`)}</pre>`,b=document.createElement(`div`);b.id=n,b.innerHTML=y,document.body.appendChild(b);try{let e=a?.printer_name||a?.usb_printer_name||``;if(typeof o.getPrinters==`function`)try{let t=window,n=Date.now(),r=[];if(Array.isArray(t.__sanubariCachedElectronPrinters)&&typeof t.__sanubariCachedElectronPrintersAt==`number`&&n-t.__sanubariCachedElectronPrintersAt<6e4?r=t.__sanubariCachedElectronPrinters:(r=await o.getPrinters(),Array.isArray(r)&&r.length>0&&(t.__sanubariCachedElectronPrinters=r,t.__sanubariCachedElectronPrintersAt=n)),Array.isArray(r)&&r.length>0){if(e){let t=r.find(t=>t.name&&t.name.toLowerCase()===e.toLowerCase()||t.displayName&&t.displayName.toLowerCase()===e.toLowerCase());t&&(e=t.name)}if(!e){let t=r.find(e=>e.isDefault),n=r.find(e=>/pos80|pos58|pos-|thermal|receipt|tm-t|tm-u|xprinter|eppos|vsc|blueprint|panda|iware|codesoft|rpp|mtp/i.test(`${e.name||``} ${e.displayName||``}`)),i=e=>/microsoft print to pdf|xps document writer|onenote|fax/i.test(e||``),a=r.find(e=>!i(e.name));t&&!i(t.name)?e=t.name:n?e=n.name:a?e=a.name:t&&(e=t.name)}}}catch{}await new Promise(e=>requestAnimationFrame(()=>e()));let t=l?u*1e3:i===`80mm`?8e4:58e3,n=await o.printReceipt({silent:!0,printerName:e,pageSize:{width:t,height:2e5}});(!n||!n.success)&&(n=await o.printReceipt({silent:!0,printerName:e,pageSize:`A4`})),(!n||!n.success)&&e!==``&&await o.printReceipt({silent:!0,printerName:``,pageSize:`A4`})}finally{b.parentNode&&b.parentNode.removeChild(b),_.parentNode&&_.parentNode.removeChild(_)}})();return}if(k()&&t){let e=j();if(e&&e.address)try{let a=O(d(t,r,i));window.SanubariAndroidBluetooth.printEscPosBase64(a,e.address,Math.max(1,n));return}catch{}}let s=`sanubari-pos-silent-print-frame`,c=document.getElementById(s);c&&c.parentNode&&c.parentNode.removeChild(c);let l=document.createElement(`iframe`);l.id=s,l.setAttribute(`aria-hidden`,`true`),l.style.position=`fixed`,l.style.right=`0`,l.style.bottom=`0`,l.style.width=`0`,l.style.height=`0`,l.style.border=`0`,l.style.opacity=`0`,l.style.pointerEvents=`none`,l.style.zIndex=`-1`,document.body.appendChild(l);let u=l.contentWindow,f=l.contentDocument||u?.document;if(!f||!u)return;let p=!1,m=()=>{if(!p){p=!0;try{u.focus(),u.print()}catch{}window.setTimeout(()=>{l.parentNode&&l.parentNode.removeChild(l)},3e4)}};l.onload=m,f.open(),f.write(e),f.close(),window.setTimeout(m,30)}function p(e,t=`58mm`){let n=typeof t==`string`?{paper_width:t}:t||{},r=n.paper_width||`58mm`,i=r===`custom`,a=Math.max(30,Math.min(120,Number(n.custom_paper_width_mm)||58)),s=Math.max(20,Math.min(a,Number(n.custom_printable_width_mm)||a-4)),c=n.margin_horizontal||`2mm`,l=Math.max(1,Number(n.copies)||1),d=u(e,n),p=i?`${s}mm`:r===`80mm`?n.custom_printable_width_mm?`${n.custom_printable_width_mm}mm`:`72mm`:`48mm`,m=i?`${a}mm auto`:r===`80mm`?`80mm auto`:`58mm auto`,h=n.font_family||`sans-serif`,g=`system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Plus Jakarta Sans', Helvetica, Arial, sans-serif`;h===`courier`?g=`'Courier New', Courier, monospace`:h===`consolas`||h===`monospace`?g=`'Consolas', 'Lucida Console', 'Courier New', monospace`:h===`roboto-mono`&&(g=`'Roboto Mono', monospace, 'Courier New'`);let _=n.font_size===`large`?`large`:`normal`,v=r===`80mm`||i&&a>=75?`13px`:`11.5px`;_===`large`&&(v=r===`80mm`||i&&a>=75?`14.5px`:`12.5px`);let y=(n.font_weight||`normal`)===`bold`?`bold`:`normal`,b=n.formatting===`plain`?`<pre>${d.replace(/</g,`&lt;`).replace(/>/g,`&gt;`)}</pre>`:o(e,n),x=[`SALINAN PELANGGAN`,`SALINAN KASIR / TOKO`,`SALINAN BAR / DAPUR`],S=``;for(let e=0;e<l;e++){let t=l>1?`<div style="text-align:center;font-weight:bold;font-size:10px;padding:3px 0;margin-bottom:4px;border-bottom:1px dashed #000;">[ ${x[e]||`SALINAN #${e+1}`} ]</div>`:``,n=e<l-1?`<div style="text-align:center;font-size:10px;margin:12px 0;border-top:1px dashed #000;padding-top:4px;color:#000;">- - - - - POTONG DI SINI - - - - -</div>`:``;S+=`<div class="receipt-copy">${t}${b}</div>${n}`}f(`
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk #${e.order_number}</title>
    <style>
        @page {
            size: ${m};
            margin: 0;
        }
        body {
            margin: 0 auto;
            padding: 2mm ${c};
            width: ${p};
            box-sizing: border-box;
            font-family: ${g};
            font-size: ${v};
            font-weight: ${y};
            line-height: 1.55;
            letter-spacing: 0.015em;
            color: #000000;
            background: #ffffff;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            font-variant-numeric: tabular-nums;
            text-rendering: geometricPrecision;
        }
        pre {
            margin: 0;
            white-space: pre !important;
            overflow: hidden !important;
            word-break: normal !important;
            font-family: inherit;
            font-size: inherit;
            font-weight: inherit;
            color: #000000;
        }
        table {
            border-collapse: collapse;
            color: #000000;
        }
        @media print {
            body {
                width: 100%;
                padding: 0 ${c};
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    ${S}
</body>
</html>
    `,d,l,!!n.open_cash_drawer,r,n)}function m(e,t=`58mm`){let n=typeof t==`string`?{paper_width:t}:t||{},r=u(e,n),i=new TextEncoder().encode(r+`




`),a=new Uint8Array([27,64]),o=new Uint8Array([27,77,0,27,51,38]),s=n.font_weight===`bold`?new Uint8Array([27,69,1]):new Uint8Array([27,69,0]),c=n.open_cash_drawer?new Uint8Array([27,112,0,25,250]):new Uint8Array([]),l=(n.paper_width||`58mm`)===`80mm`,d=n.paper_width===`custom`,f=Number(n.custom_paper_width_mm)||58,p=l||d&&f>=75?new Uint8Array([29,86,0]):new Uint8Array([]),m=a.length+o.length+s.length+c.length+i.length+p.length,h=new Uint8Array(m),g=0;return h.set(a,g),g+=a.length,h.set(o,g),g+=o.length,h.set(s,g),g+=s.length,c.length>0&&(h.set(c,g),g+=c.length),h.set(i,g),g+=i.length,p.length>0&&(h.set(p,g),g+=p.length),h}var h=`sanubari_pos_usb_printer_v1`,g=null,_=null;function v(){return typeof window<`u`&&!!window.electronAPI?.isDesktop}async function y(){if(typeof window>`u`)return[];let e=window.electronAPI;if(e&&typeof e.getPrinters==`function`)try{let t=await e.getPrinters();if(Array.isArray(t))return t.map(e=>({name:e.name||``,displayName:e.displayName||e.name||``,isDefault:!!e.isDefault,description:e.description||``,status:e.status}))}catch(e){console.warn(`Failed to get printers from electronAPI:`,e)}return[]}function b(){return typeof navigator<`u`&&`usb`in navigator&&typeof navigator.usb?.requestDevice==`function`}function x(){if(typeof window>`u`)return null;try{let e=localStorage.getItem(h);return e?JSON.parse(e):null}catch{return null}}function S(e){if(!(typeof window>`u`))try{e?localStorage.setItem(h,JSON.stringify(e)):localStorage.removeItem(h)}catch{}}async function ee(){if(!b())return!1;try{let e=x();if(!e)return!1;let t=(await navigator.usb.getDevices()).find(t=>t.vendorId===e.vendorId&&t.productId===e.productId);if(!t)return!1;await t.open(),t.configuration===null&&await t.selectConfiguration(1);let n=null,r=null;if(t.configuration&&Array.isArray(t.configuration.interfaces))for(let e of t.configuration.interfaces){for(let t of e.alternates||[]){for(let i of t.endpoints||[])if(i.direction===`out`&&(i.type===`bulk`||i.type===`interrupt`)){n=e.interfaceNumber,r=i.endpointNumber;break}if(r!==null)break}if(r!==null)break}if(n!==null)try{await t.claimInterface(n)}catch{}return g=t,_=r,!0}catch{return!1}}async function C(){if(!b())throw Error(`Browser ini tidak mendukung WebUSB. Silakan gunakan Google Chrome atau Microsoft Edge di Windows.`);let e=await navigator.usb.requestDevice({filters:[]});if(!e)return null;await e.open(),e.configuration===null&&await e.selectConfiguration(1);let t=null,n=null;if(e.configuration&&Array.isArray(e.configuration.interfaces))for(let r of e.configuration.interfaces){for(let e of r.alternates||[]){for(let i of e.endpoints||[])if(i.direction===`out`&&(i.type===`bulk`||i.type===`interrupt`)){t=r.interfaceNumber,n=i.endpointNumber;break}if(n!==null)break}if(n!==null)break}if(t!==null)try{await e.claimInterface(t)}catch{}g=e,_=n;let r=`0x`+e.vendorId.toString(16).padStart(4,`0`).toUpperCase(),i=`0x`+e.productId.toString(16).padStart(4,`0`).toUpperCase(),a={name:e.productName||`Thermal USB Printer (${r}:${i})`,vendorId:e.vendorId,productId:e.productId,productName:e.productName||`Thermal POS Printer`,manufacturerName:e.manufacturerName,serialNumber:e.serialNumber,connected:!0};return S(a),a}async function w(e,t=`58mm`){let n=m(e,typeof t==`string`?{paper_width:t}:t||{});if((!g||!g.opened)&&!await ee()&&!await C())return!1;if(!g)throw Error(`Printer USB tidak terhubung.`);let r=_??1;return await g.transferOut(r,n),!0}var T=`sanubari_pos_bt_printer_v1`,E=null,D=null;function O(e){let t=``,n=e.byteLength;for(let r=0;r<n;r++)t+=String.fromCharCode(e[r]);return typeof window<`u`?window.btoa(t):``}function k(){if(typeof window>`u`)return!1;let e=window.SanubariAndroidBluetooth;try{return!!(e&&typeof e.isNativeAvailable==`function`&&e.isNativeAvailable())}catch{return!!e}}function A(){return typeof navigator>`u`?!1:!!navigator.bluetooth}function j(){if(typeof window>`u`)return null;if(k())try{let e=window.SanubariAndroidBluetooth.getStatus(),t=JSON.parse(e);if(t&&t.savedAddress)return{name:t.savedName||`Printer (${t.savedAddress})`,address:t.savedAddress,bonded:!0,isPrinter:!0,connected:!0,source:`android-native`}}catch{}if(E&&D)return{name:E.name||`Printer Bluetooth (Web)`,address:E.id||`WEB-BT`,bonded:!0,isPrinter:!0,connected:!!E.gatt?.connected,source:`web-bluetooth`};try{let e=window.localStorage.getItem(T);if(e)return JSON.parse(e)}catch{}return null}function M(e){if(!(typeof window>`u`))try{e?window.localStorage.setItem(T,JSON.stringify(e)):window.localStorage.removeItem(T)}catch{}}function N(){if(!k())return[];try{let e=window.SanubariAndroidBluetooth.getDevices(),t=JSON.parse(e);return Array.isArray(t)?t.sort((e,t)=>e.connected&&!t.connected?-1:!e.connected&&t.connected?1:e.isPrinter&&!t.isPrinter?-1:!e.isPrinter&&t.isPrinter?1:e.bonded&&!t.bonded?-1:!e.bonded&&t.bonded?1:(e.name||``).localeCompare(t.name||``)):[]}catch{return[]}}function P(){if(!k())return!1;try{return window.SanubariAndroidBluetooth.startScan(),!0}catch{return!1}}function te(){if(k())try{window.SanubariAndroidBluetooth.stopScan()}catch{}}function F(){if(k())try{window.SanubariAndroidBluetooth.openBluetoothSettings();return}catch{}if(typeof window<`u`)try{window.location.href=`intent:#Intent;action=android.settings.BLUETOOTH_SETTINGS;end`}catch{}}function I(e){return new Promise(t=>{if(!k()){t({success:!1,message:`Jembatan Bluetooth Native Android tidak tersedia.`});return}let n=!1,r=window.setTimeout(()=>{n||(n=!0,window.removeEventListener(`sanubari-bt-connect-result`,i),t({success:!1,address:e,message:`Waktu koneksi habis (timeout). Pastikan printer Bluetooth menyala dan berada di dekat perangkat.`}))},16e3),i=a=>{if(n)return;let o=a.detail||{};o.disconnected||(n=!0,window.clearTimeout(r),window.removeEventListener(`sanubari-bt-connect-result`,i),o.success&&M({name:o.name||`Printer (${e})`,address:o.address||e,bonded:!0,isPrinter:!0,connected:!0,source:`android-native`}),t({success:!!o.success,name:o.name,address:o.address||e,message:o.message||(o.success?`Terhubung ke printer!`:`Gagal menghubungkan printer.`)}))};window.addEventListener(`sanubari-bt-connect-result`,i);try{window.SanubariAndroidBluetooth.connectDevice(e)}catch(a){n||(n=!0,window.clearTimeout(r),window.removeEventListener(`sanubari-bt-connect-result`,i),t({success:!1,address:e,message:a?.message||`Gagal memanggil koneksi Bluetooth Android.`}))}})}function L(){if(M(null),k())try{window.SanubariAndroidBluetooth.disconnectDevice()}catch{}if(E){try{E.gatt?.connected&&E.gatt.disconnect()}catch{}E=null,D=null}}async function R(){let e=navigator;if(!e.bluetooth)throw Error(`Web Bluetooth tidak tersedia di browser ini.`);try{let t=await e.bluetooth.requestDevice({acceptAllDevices:!0,optionalServices:[`000018f0-0000-1000-8000-00805f9b34fb`,`49535343-fe7d-4ae5-8fa9-9fafd205e455`,`0000e0ff-0000-1000-8000-00805f9b34fb`,`0000ff00-0000-1000-8000-00805f9b34fb`,`e7810a71-73ae-499d-8c15-faa9aef0c3f1`]});if(!t.gatt)throw Error(`Perangkat printer tidak mendukung koneksi GATT.`);let n=await(await t.gatt.connect()).getPrimaryServices(),r=null;for(let e of n){let t=await e.getCharacteristics();for(let e of t)if(e.properties.write||e.properties.writeWithoutResponse){r=e;break}if(r)break}if(!r)throw Error(`Tidak ditemukan karakteristik cetak pada perangkat Bluetooth ini.`);E=t,D=r;let i={name:t.name||`Printer Bluetooth`,address:t.id||`WEB-BT`,bonded:!0,isPrinter:!0,connected:!0,source:`web-bluetooth`};return M(i),i}catch(e){if(e?.name===`NotFoundError`)return null;throw e}}function z(e,t=`58mm`){return`rawbt:base64,${O(m(e,typeof t==`string`?{paper_width:t}:t||{}))}`}function B(e,t=`58mm`,n){return new Promise(r=>{if(!k()){r({success:!1,message:`Fitur Bluetooth Native Android belum aktif.`});return}let i=typeof t==`string`?{paper_width:t}:t||{},a=Math.max(1,Number(i.copies)||1),o=O(m(e,i)),s=j(),c=n||s?.address||``,l=!1,u=window.setTimeout(()=>{l||(l=!0,window.removeEventListener(`sanubari-bt-print-result`,d),r({success:!1,message:`Waktu cetak habis (timeout). Pastikan printer Bluetooth menyala dan kertas tersedia.`}))},2e4),d=e=>{if(l)return;l=!0,window.clearTimeout(u),window.removeEventListener(`sanubari-bt-print-result`,d);let t=e.detail||{};r({success:!!t.success,needSelectPrinter:!!t.needSelectPrinter,name:t.name,address:t.address,message:t.message||(t.success?`Struk berhasil dicetak!`:`Gagal mencetak struk.`)})};window.addEventListener(`sanubari-bt-print-result`,d);try{window.SanubariAndroidBluetooth.printEscPosBase64(o,c,a)}catch(e){l||(l=!0,window.clearTimeout(u),window.removeEventListener(`sanubari-bt-print-result`,d),r({success:!1,message:e?.message||`Gagal mengirim data cetak ke printer Bluetooth.`}))}})}async function ne(e,t=`58mm`,n){if(k()){let r=await B(e,t,n);if(!r.success){let e=Error(r.message);throw e.needSelectPrinter=r.needSelectPrinter,e}return!0}if(!navigator.bluetooth){let e=Error(`Web Bluetooth tidak didukung di WebView ini. Gunakan fitur Pencarian Printer Bluetooth di aplikasi.`);throw e.code=`BT_UNSUPPORTED_WEBVIEW`,e}let r=typeof t==`string`?{paper_width:t}:t||{},i=Math.max(1,Number(r.copies)||1);try{let t=D;if(!t||!E?.gatt?.connected){if(!await R())return!1;t=D}if(!t)throw Error(`Tidak ditemukan karakteristik cetak pada printer Bluetooth ini.`);let n=m(e,r),a=!!t.properties.writeWithoutResponse,o=a?180:120,s=a?6:10;for(let e=0;e<i;e++){for(let e=0;e<n.length;e+=o){let r=n.slice(e,e+o);a?await t.writeValueWithoutResponse(r):t.properties.write?await t.writeValueWithResponse(r):await t.writeValueWithoutResponse(r),e+o<n.length&&await new Promise(e=>setTimeout(e,s))}e<i-1&&await new Promise(e=>setTimeout(e,350))}return!0}catch(e){if(D=null,e.name===`NotFoundError`)return!1;throw e}}function re(e,t){let r=(t||e.customer_phone||``).replace(/[^0-9]/g,``);r.startsWith(`0`)&&(r=`62`+r.substring(1));let o=i(e.items).map((e,t)=>{if(e.type===`bundle`){let r=e.items.map((e,t)=>{let r=n(e.variant_label),i=r&&r!==`Default`&&r!==`Standar`&&r!==`Standard`?` (${r})`:``;return`   ITEM ${t+1}: ${e.product_name}${i} (${e.unit_qty}x = Rp ${s(e.discounted_line_price)})`}).join(`
`);return`${t+1}. *${e.bundleName}* (${e.bundleQty}x)\n${r}\n   Total Paket: Rp ${s(e.totalDiscounted)}`}let r=e.item,i=n(r.variant_label),a=i?` (${i})`:``,o=Array.isArray(r.serial_numbers)&&r.serial_numbers.length>0?`\n   S/N: ${r.serial_numbers.join(`, `)}`:``;return`${t+1}. *${r.product_name}*${a}\n   ${r.quantity}x @ Rp ${s(r.price)} = Rp ${s(r.subtotal)}${r.custom_notes&&!/^Bundling:/i.test(r.custom_notes)?`\n   _${r.custom_notes}_`:``}${o}`}).join(`

`),c=`*${e.store_name.toUpperCase()}*\n`;c+=`_${e.tagline||`Specialty Coffee Roastery`}_\n`,c+=`========================================
`,c+=`*STRUK PEMBELIAN*
`,c+=`========================================
`,c+=`No. Struk : #${e.order_number}\n`,c+=`Tanggal   : ${e.date}\n`,c+=`Kasir     : ${e.cashier_name}\n`,e.customer_name&&e.customer_name!==`Pelanggan Kasir`&&(c+=`Pelanggan : ${e.customer_name}\n`),e.customer_phone&&e.customer_phone!==`-`&&(c+=`Telepon   : ${e.customer_phone}\n`),e.customer_address&&e.customer_address!==`Toko Fisik / POS Kasir`&&(c+=`Alamat    : ${e.customer_address}\n`),e.shipping_courier&&(e.shipping_cost||0)>0&&(c+=`Ekspedisi : ${e.shipping_courier}\n`),c+=`----------------------------------------
`,c+=`*RINCIAN PESANAN:*

`,c+=`${o}\n`,c+=`----------------------------------------
`,c+=`Subtotal  : Rp ${s(e.subtotal)}\n`,e.discount_amount>0&&(c+=`Diskon    : -Rp ${s(e.discount_amount)}\n`),e.shipping_cost&&e.shipping_cost>0&&(c+=`Ongkir    : Rp ${s(e.shipping_cost)}\n`);let l=a(e.items);if(l&&(c+=`Total Full: Rp ${s(l.totalFull)}\n`,c+=`DP (${l.dpPercentLabel}) : Rp ${s(l.dpPaid)}\n`,c+=`Sisa Bayar: Rp ${s(l.dpRemaining)}\n`),c+=`*TOTAL    : Rp ${s(e.total_amount)}*\n`,c+=`Metode    : ${e.payment_method_label}\n`,e.split_payment){let t=e.split_payment.non_cash_method===`qris`?`QRIS`:e.split_payment.non_cash_method===`debit`?`Debit/EDC`:`Transfer`;c+=`Tunai     : Rp ${s(e.split_payment.cash_amount)}\n`,c+=`${t.padEnd(10,` `)}: Rp ${s(e.split_payment.non_cash_amount)}\n`}else e.cash_tendered&&e.cash_tendered>0&&(c+=`Tunai     : Rp ${s(e.cash_tendered)}\n`,c+=`Kembalian : Rp ${s(e.cash_change||0)}\n`);c+=`----------------------------------------
`,c+=`${e.footer_note||`Terima kasih telah berbelanja di Alat Kopi Malang!`}\n`,e.instagram&&(c+=`\nInstagram: https://instagram.com/${e.instagram.replace(`@`,``)}\n`);let u=encodeURIComponent(c);return r?`https://wa.me/${r}?text=${u}`:`https://wa.me/?text=${u}`}function ie(e,t=`58mm`){let n=t===`80mm`?42:32,r=`-`.repeat(n),i=`=`.repeat(n),a=[];a.push(c(e.store_name.toUpperCase(),n)),a.push(c(`RINGKASAN PENJUALAN POS`,n)),a.push(i),a.push(l(`Periode:`,e.period_title,n)),a.push(l(`Dicetak:`,e.printed_at,n)),a.push(l(`Kasir:`,e.cashier_name,n)),a.push(r),a.push(l(`Total Transaksi`,`${e.total_transactions} Trx`,n)),a.push(l(`Total Omset`,`Rp ${s(e.total_revenue)}`,n)),a.push(l(`Rata-rata/Trx`,`Rp ${s(e.average_order_value)}`,n)),a.push(r),a.push(c(`METODE PEMBAYARAN`,n));for(let t of e.payment_breakdown)a.push(l(`${t.label} (${t.count})`,`Rp ${s(t.total)}`,n));if(a.push(r),e.cash_drawer&&(a.push(c(`ARUS KAS TUNAI LACI`,n)),a.push(l(`Penjualan Tunai`,`+Rp ${s(e.cash_drawer.cash_sales)}`,n)),a.push(l(`Kas Masuk Lain`,`+Rp ${s(e.cash_drawer.cash_in)}`,n)),a.push(l(`Kas Keluar Toko`,`-Rp ${s(e.cash_drawer.cash_out)}`,n)),a.push(l(`TOTAL KAS DI LACI`,`Rp ${s(e.cash_drawer.net_cash)}`,n)),a.push(r)),e.top_products&&e.top_products.length>0){a.push(c(`PRODUK TERLARIS`,n));for(let t of e.top_products.slice(0,5))a.push(t.name.length>n?t.name.substring(0,n):t.name),a.push(l(`  ${t.quantity}x (${t.variant})`,`Rp ${s(t.total)}`,n));a.push(r)}return a.push(i),a.push(c(`LAPORAN RESMI POS AKM`,n)),a.join(`
`)}function V(e,t=`58mm`){let n=ie(e,t),r=t===`80mm`?`76mm`:`48mm`,i=t===`80mm`?`80mm auto`:`58mm auto`;f(`
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan - ${e.period_title}</title>
    <style>
        @page {
            size: ${i};
            margin: 0;
        }
        body {
            margin: 0;
            padding: 2mm;
            width: ${r};
            font-family: 'Courier New', Courier, monospace, -apple-system;
            font-size: ${t===`80mm`?`12px`:`10.5px`};
            line-height: 1.25;
            color: #000;
            background: #fff;
        }
        pre {
            margin: 0;
            white-space: pre-wrap;
            word-break: break-word;
            font-family: inherit;
            font-size: inherit;
        }
        @media print {
            body {
                width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <pre>${n.replace(/</g,`&lt;`).replace(/>/g,`&gt;`)}</pre>
</body>
</html>
    `,n,1,!1,t)}function H(e,t=`58mm`,n){let r=n?.receipt_columns||(t===`80mm`?42:32),i=`-`.repeat(r),a=`=`.repeat(r),o=[];if(o.push(c(e.store_name.toUpperCase(),r)),o.push(c(`LAPORAN LABA RUGI (P&L)`,r)),o.push(a),o.push(l(`Periode:`,e.period_title,r)),o.push(l(`Dicetak:`,e.printed_at,r)),o.push(l(`Kasir:`,e.cashier_name,r)),o.push(i),o.push(c(`1. PENDAPATAN PENJUALAN`,r)),o.push(l(`Total Transaksi`,`${e.total_transactions} Trx`,r)),o.push(l(`Barang Terjual`,`${e.items_sold} Item`,r)),o.push(l(`Penjualan Kotor`,`Rp ${s(e.gross_sales)}`,r)),e.total_discounts>0&&o.push(l(`Diskon Penjualan`,`-Rp ${s(e.total_discounts)}`,r)),o.push(l(`PENJUALAN BERSIH`,`Rp ${s(e.net_sales)}`,r)),o.push(i),o.push(c(`2. HARGA POKOK PENJUALAN`,r)),o.push(l(`Total HPP (COGS)`,`-Rp ${s(e.total_cogs)}`,r)),o.push(i),o.push(c(`3. LABA KOTOR (GROSS)`,r)),o.push(l(`Laba Kotor`,`Rp ${s(e.gross_profit)}`,r)),o.push(l(`Gross Margin`,`${e.gross_margin_pct}%`,r)),o.push(i),e.total_expenses>0||e.expense_breakdown&&e.expense_breakdown.length>0){if(o.push(c(`4. BEBAN KAS OPERASIONAL`,r)),e.expense_breakdown)for(let t of e.expense_breakdown)o.push(l(`- ${t.label}`,`-Rp ${s(t.total)}`,r));o.push(l(`TOTAL BEBAN KAS`,`-Rp ${s(e.total_expenses)}`,r)),o.push(i)}e.other_income>0&&(o.push(l(`Pendapatan Lain`,`+Rp ${s(e.other_income)}`,r)),o.push(i)),o.push(a),o.push(l(`LABA BERSIH (NET)`,`Rp ${s(e.net_profit)}`,r)),o.push(l(`Net Profit Margin`,`${e.net_margin_pct}%`,r)),o.push(a),o.push(c(`ALAT KOPI MALANG POS`,r));let u=n?.margin_feed_lines||2;for(let e=0;e<u;e++)o.push(``);return o.join(`
`)}function U(e,t=`58mm`,n){let r=H(e,t,n),i=t===`80mm`?`76mm`:`48mm`,a=t===`80mm`?`80mm auto`:`58mm auto`,o=n?.margin_horizontal||`1mm`;f(`
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Laba Rugi - ${e.period_title}</title>
    <style>
        @page {
            size: ${a};
            margin-left: ${o};
            margin-right: ${o};
            margin-top: 0;
            margin-bottom: 0;
        }
        body {
            margin: 0;
            padding: 2mm ${o};
            width: ${i};
            font-family: 'Courier New', Courier, monospace, -apple-system;
            font-size: ${t===`80mm`?`12px`:`10.5px`};
            line-height: 1.25;
            color: #000;
            background: #fff;
        }
        pre {
            margin: 0;
            white-space: pre-wrap;
            word-break: break-word;
            font-family: inherit;
            font-size: inherit;
        }
        @media print {
            body {
                width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <pre>${r.replace(/</g,`&lt;`).replace(/>/g,`&gt;`)}</pre>
</body>
</html>
    `,r,1,!1,t)}function W(e){let t=e.items.map((e,t)=>{let r=n(e.variant_label),i=r?` (${r})`:``;return`${t+1}. *${e.product_name}*${i}\n   ${e.quantity}x @ Rp ${s(e.price)} = Rp ${s(e.subtotal)}${e.custom_notes&&!/^Bundling:/i.test(e.custom_notes)?`\n   _${e.custom_notes}_`:``}`}).join(`

`),r=`*${e.store_name.toUpperCase()}*\n`;return e.tagline&&(r+=`_${e.tagline}_\n`),r+=`========================================
`,r+=`*ESTIMASI PESANAN (PRE-BILL)*
`,r+=`========================================
`,r+=`Status    : Menunggu Pembayaran
`,r+=`Waktu     : ${e.date}\n`,r+=`Kasir     : ${e.cashier_name}\n`,e.customer_name&&e.customer_name.trim()&&(r+=`Pelanggan : ${e.customer_name.trim()}\n`),e.customer_phone&&e.customer_phone.trim()&&(r+=`Telepon   : ${e.customer_phone.trim()}\n`),e.customer_address&&e.customer_address.trim()&&(r+=`Alamat    : ${e.customer_address.trim()}\n`),e.shipping_courier&&(e.shipping_cost||0)>0&&(r+=`Ekspedisi : ${e.shipping_courier.trim()}\n`),e.notes&&e.notes.trim()&&(r+=`Catatan   : ${e.notes.trim()}\n`),r+=`----------------------------------------
`,r+=`*RINCIAN PESANAN:*

`,r+=`${t}\n`,r+=`----------------------------------------
`,r+=`Subtotal  : Rp ${s(e.subtotal)}\n`,e.discount_amount>0&&(r+=`Diskon    : -Rp ${s(e.discount_amount)}\n`),e.shipping_cost&&e.shipping_cost>0&&(r+=`Ongkir    : Rp ${s(e.shipping_cost)}\n`),r+=`*TOTAL TAGIHAN : Rp ${s(e.total_amount)}*\n`,r+=`----------------------------------------
`,(e.bank_info||e.qris_instructions)&&(r+=`*Informasi Pembayaran:*
`,e.bank_info&&(r+=`- Rekening: ${e.bank_info}\n`),e.qris_instructions&&(r+=`- QRIS: ${e.qris_instructions}\n`),r+=`----------------------------------------
`),r+=`Silakan konfirmasi pesanan ini atau lakukan pembayaran di kasir / transfer bank.
Terima kasih!
`,e.instagram&&(r+=`\nInstagram: https://instagram.com/${e.instagram.replace(`@`,``)}\n`),r}function ae(e,t){let n=(t||e.customer_phone||``).replace(/[^0-9]/g,``);n.startsWith(`0`)&&(n=`62`+n.substring(1));let r=W(e),i=encodeURIComponent(r);return n?`https://wa.me/${n}?text=${i}`:`https://wa.me/?text=${i}`}function G(e,t=`58mm`){let r=t===`80mm`?42:32,i=`-`.repeat(r),a=`=`.repeat(r),o=[];o.push(c(e.store_name.toUpperCase(),r)),e.tagline&&o.push(c(e.tagline,r)),e.address&&o.push(c(e.address,r)),e.phone&&o.push(c(`Telp/WA: ${e.phone}`,r)),o.push(a),o.push(c(`ESTIMASI PESANAN (PRE-BILL)`,r)),o.push(c(`** BELUM DIBAYAR **`,r)),o.push(i),o.push(l(`Waktu:`,e.date,r)),o.push(l(`Kasir:`,e.cashier_name,r)),e.customer_name&&o.push(l(`Pelanggan:`,e.customer_name,r)),e.customer_phone&&o.push(l(`Telp/WA:`,e.customer_phone,r)),e.customer_address&&o.push(`Alamat: ${e.customer_address}`),o.push(i);for(let t of e.items){let e=t.product_name.length>r?t.product_name.substring(0,r):t.product_name;o.push(e);let i=n(t.variant_label),a=i?`  ${t.quantity}x @${s(t.price)} (${i})`:`  ${t.quantity}x @${s(t.price)}`,c=`Rp ${s(t.subtotal)}`;o.push(l(a,c,r))}if(o.push(i),o.push(l(`Subtotal`,`Rp ${s(e.subtotal)}`,r)),e.discount_amount>0&&o.push(l(`Diskon`,`-Rp ${s(e.discount_amount)}`,r)),e.shipping_cost&&e.shipping_cost>0){let t=e.shipping_courier?` (${e.shipping_courier})`:``;o.push(l(`Ongkir${t}`,`Rp ${s(e.shipping_cost)}`,r))}return o.push(a),o.push(l(`TOTAL TAGIHAN`,`Rp ${s(e.total_amount)}`,r)),o.push(i),e.bank_info&&(o.push(c(`PEMBAYARAN TRANSFER:`,r)),o.push(c(e.bank_info,r)),o.push(i)),o.push(c(`Silakan lakukan pembayaran di kasir`,r)),o.push(c(`Terima kasih!`,r)),o.join(`
`)}function oe(e,t=`58mm`){let n=G(e,t);f(`
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pre-Bill / Estimasi Pesanan</title>
    <style>
        @page {
            size: ${t===`80mm`?`80mm auto`:`58mm auto`};
            margin: 0;
        }
        body {
            margin: 0;
            padding: 2mm;
            width: ${t===`80mm`?`76mm`:`48mm`};
            font-family: 'Courier New', Courier, monospace, -apple-system;
            font-size: ${t===`80mm`?`12px`:`10.5px`};
            line-height: 1.25;
            color: #000;
            background: #fff;
        }
        pre {
            margin: 0;
            white-space: pre-wrap;
            word-break: break-word;
            font-family: inherit;
            font-size: inherit;
        }
        @media print {
            body {
                width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <pre>${n.replace(/</g,`&lt;`).replace(/>/g,`&gt;`)}</pre>
</body>
</html>
    `,n,1,!1,t)}function se(e){let t=``,n=32768;for(let r=0;r<e.length;r+=n)t+=String.fromCharCode(...e.subarray(r,r+n));return t}async function K(e,t=96){if(typeof window>`u`||!e)return null;let n=e.trim();if(!n||n===`/images/products/manual-order.svg`)return null;let r=n;try{if(n.startsWith(`http://`)||n.startsWith(`https://`)){let e=new URL(n),t=window.location.hostname.replace(/^www\./,``);(e.hostname.replace(/^www\./,``)===t||e.pathname.startsWith(`/storage/`)||e.pathname.startsWith(`/brand/`))&&(r=`${e.pathname}${e.search}`)}else!n.startsWith(`data:`)&&!n.startsWith(`blob:`)&&(r=n.startsWith(`/`)?n:`/${n}`)}catch{}let i=null;try{let e=r,n=!1;if(!r.startsWith(`data:`)&&!r.startsWith(`blob:`))try{let t=typeof AbortController<`u`?new AbortController:null,n=t?window.setTimeout(()=>t.abort(),3e3):null,a=await fetch(r,{credentials:`same-origin`,signal:t?.signal});if(n!==null&&window.clearTimeout(n),a.ok){let t=await a.blob();i=URL.createObjectURL(t),e=i}else return null}catch{n=!0}let a=await new Promise(t=>{let r=new Image;n&&(r.crossOrigin=`anonymous`);let i=window.setTimeout(()=>t(null),3e3);r.onload=()=>{window.clearTimeout(i),t(r)},r.onerror=()=>{window.clearTimeout(i),t(null)},r.src=e});if(!a||!a.naturalWidth||!a.naturalHeight)return null;let o=document.createElement(`canvas`);o.width=t,o.height=t;let s=o.getContext(`2d`);if(!s)return null;s.fillStyle=`#ffffff`,s.fillRect(0,0,t,t);let c=Math.max(t/a.naturalWidth,t/a.naturalHeight),l=a.naturalWidth*c,u=a.naturalHeight*c,d=(t-l)/2,f=(t-u)/2;s.drawImage(a,d,f,l,u);let p=o.toDataURL(`image/jpeg`,.82).split(`,`)[1];if(!p)return null;let m=atob(p),h=new Uint8Array(m.length);for(let e=0;e<m.length;e++)h[e]=m.charCodeAt(e);return{bytes:h,width:t,height:t}}catch{return null}finally{i&&URL.revokeObjectURL(i)}}async function q(e){let t=new Map,n=Array.from(new Set(e.map(e=>(e.image||``).trim()).filter(Boolean)));if(n.length===0)return t;let r=await Promise.all(n.map(async e=>({url:e,img:await K(e,96)})));for(let e of r)e.img&&t.set(e.url,e.img);return t}function J(e,t){let r=595.28,o=841.89,c=553.28,l=e=>(e||``).replace(/[•★]/g,`*`).replace(/[—–]/g,`-`).replace(/[“”]/g,`"`).replace(/[‘’]/g,`'`).replace(/[^\x20-\x7E]/g,``).replace(/\\/g,`\\\\`).replace(/\(/g,`\\(`).replace(/\)/g,`\\)`),u=(e,t)=>{let n=(e||``).trim();return n.length<=t?n:n.slice(0,t-3)+`...`},d=(e,t)=>{let n=(e||``).replace(/\s+/g,` `).trim();if(!n)return[];let r=n.split(` `),i=[],a=``;for(let e of r)a?(a+` `+e).length<=t?a+=` `+e:(i.push(a),a=e):a=e;return a&&i.push(a),i},f=(e,t,n)=>{let r=(e||``).replace(/[^\x20-\x7E]/g,``);if(t===`F4`)return r.length*n*.6;let i=t===`F2`?.55:.51,a=0;for(let e=0;e<r.length;e++){let t=r[e];`ilI1.,:;!| '()`.includes(t)?a+=n*.28:`MW@%mw`.includes(t)?a+=n*.78:a+=t>=`A`&&t<=`Z`?n*(i+.09):n*i}return a},p=(e,t,n,r,i,a)=>{let s=o-t;return`BT /${r} ${i.toFixed(2)} Tf ${a[0].toFixed(3)} ${a[1].toFixed(3)} ${a[2].toFixed(3)} rg ${e.toFixed(2)} ${s.toFixed(2)} Td (${l(n)}) Tj ET`},m=(e,t,n,r,i,a)=>{let o=f(n,r,i);return p(Math.max(12,e-o),t,n,r,i,a)},h=(e,t,n,r,i,a,o)=>{let s=f(r,i,a);return p(e+Math.max(0,(t-s)/2),n,r,i,a,o)},g=(e,t,n,r,i,a,s=1)=>{let c=o-(t+r),l=[`q`];i&&l.push(`${i[0].toFixed(3)} ${i[1].toFixed(3)} ${i[2].toFixed(3)} rg`),a&&l.push(`${a[0].toFixed(3)} ${a[1].toFixed(3)} ${a[2].toFixed(3)} RG ${s.toFixed(2)} w`);let u=i&&a?`B`:i?`f`:`S`;return l.push(`${e.toFixed(2)} ${c.toFixed(2)} ${n.toFixed(2)} ${r.toFixed(2)} re ${u} Q`),l.join(` `)},_=(e,t,n,r,i,a=1)=>{let s=o-t,c=o-r;return`q ${i[0].toFixed(3)} ${i[1].toFixed(3)} ${i[2].toFixed(3)} RG ${a.toFixed(2)} w ${e.toFixed(2)} ${s.toFixed(2)} m ${n.toFixed(2)} ${c.toFixed(2)} l S Q`},v=(e.store_name||`ALAT KOPI MALANG`).toUpperCase(),y=e.tagline||`Close to Your Every Brew`,b=e.address||`Ruko Tlogomas Square Kav. 34, Jl. Raya Tlogomas, Lowokwaru, Kota Malang`,x=e.phone||`+6282132095241`,S=e.date||``,ee=e.cashier_name||`Kasir Alat Kopi Malang`,C=(e.customer_name||``).trim()||`Pelanggan Alat Kopi Malang`,w=!!(e.notes&&e.notes.toLowerCase().includes(`no. struk:`)),T=[],E=[];E.push(g(0,0,r,o,[1,1,1],null)),E.push(p(42,58,v,`F2`,17,[.067,.094,.153])),E.push(p(42,73,y,`F3`,9.5,[.294,.333,.388]));let D=88;for(let e of d(b,58))E.push(p(42,D,e,`F1`,8.5,[.42,.447,.502])),D+=12;E.push(p(42,D,`Telp/WA: ${x}`,`F1`,8.5,[.42,.447,.502]));let O=387.28;E.push(g(O,44,166,18,[.925,.992,.961],[.655,.953,.816],.8)),E.push(h(O,166,56,`FAKTUR PENJUALAN DIGITAL (A4)`,`F2`,8,[.024,.373,.275])),E.push(m(c,76,`Waktu: ${S} WIB`,`F2`,9.5,[.067,.094,.153])),E.push(m(c,90,`Kasir: ${ee}`,`F1`,9,[.294,.333,.388]));let k=w?`LUNAS (PAID)`:`ESTIMASI (PRE-BILL)`,A=w?86:112,j=c-A;w?(E.push(g(j,97,A,16,[.82,.98,.898],[.431,.906,.718],.8)),E.push(h(j,A,108,k,`F2`,8,[.024,.373,.275]))):(E.push(g(j,97,A,16,[.996,.953,.78],[.992,.902,.541],.8)),E.push(h(j,A,108,k,`F2`,8,[.471,.208,.059])));let M=Math.max(D+14,124);E.push(_(42,M,c,M,[.067,.094,.153],1.8));let N=M+18;E.push(p(42,N,`DITUJUKAN KEPADA:`,`F2`,8,[.612,.639,.686])),E.push(p(42,N+15,C,`F2`,12.5,[.067,.094,.153]));let P=N+29;if(e.customer_phone&&e.customer_phone!==`-`&&(E.push(p(42,P,`No. WhatsApp: ${e.customer_phone}`,`F1`,9,[.294,.333,.388])),P+=13),e.customer_address&&e.customer_address!==`Toko Fisik / POS Kasir`)for(let t of d(`Alamat Kirim: ${e.customer_address}`,56))E.push(p(42,P,t,`F1`,8.5,[.216,.255,.318])),P+=12;if(e.shipping_courier&&(e.shipping_cost||0)>0&&(E.push(p(42,P,`Ekspedisi: ${e.shipping_courier}`,`F1`,8.5,[.294,.333,.388])),P+=12),e.notes)for(let t of d(`Catatan: ${e.notes}`,60))E.push(p(42,P,t,`F3`,8.5,[.42,.447,.502])),P+=12;E.push(m(c,N,`STATUS DOKUMEN:`,`F2`,8,[.612,.639,.686])),E.push(m(c,N+14,w?`PEMBAYARAN LUNAS`:`MENUNGGU PEMBAYARAN`,`F2`,9.5,w?[.024,.373,.275]:[.573,.251,.055])),E.push(m(c,N+27,`POS Cashier Digital Invoice`,`F1`,8.5,[.42,.447,.502]));let te=Math.max(P+12,N+46),F=!!(t&&t.size>0),I=F?108:76,L=F?38:44,R=F?42:48,z=398.28,B=549.28,ne=new Map,re=[];if(t){let e=1;for(let[n,r]of t.entries()){let t=`Im${e++}`;ne.set(n,t),re.push({name:t,data:r})}}let ie=(e,t,n)=>{if(!F)return;let r=n+6,i=(t||``).trim(),a=i?ne.get(i):void 0;if(a){let t=o-(r+26);e.push(`q ${26 .toFixed(2)} 0 0 ${26 .toFixed(2)} ${74 .toFixed(2)} ${t.toFixed(2)} cm /${a} Do Q`),e.push(g(74,r,26,26,null,[.898,.906,.922],.6))}else e.push(g(74,r,26,26,[.96,.965,.97],[.898,.906,.922],.5))},V=(e,t)=>{e.push(h(42,28,t,`NO`,`F2`,8,[.294,.333,.388])),e.push(p(I,t,`DESKRIPSI PRODUK & VARIAN`,`F2`,8,[.294,.333,.388])),e.push(m(z,t,`HARGA`,`F2`,8,[.294,.333,.388])),e.push(h(423.28,40,t,`QTY`,`F2`,8,[.294,.333,.388])),e.push(m(B,t,`JUMLAH (IDR)`,`F2`,8,[.294,.333,.388]));let n=t+8;return e.push(_(42,n,c,n,[.82,.835,.859],1.3)),n},H=e=>(E.length>0&&T.push(E),E=[],E.push(g(0,0,r,o,[1,1,1],null)),E.push(p(42,46,`${v} - LANJUTAN INVOICE`,`F2`,11,[.067,.094,.153])),E.push(m(c,46,`${C} | ${S} WIB`,`F1`,8.5,[.42,.447,.502])),E.push(_(42,56,c,56,[.067,.094,.153],1.2)),e?V(E,74):72),U=V(E,te),W=777.89,ae=i(e.items);for(let e=0;e<ae.length;e++){let t=ae[e];if(t.type===`bundle`){let r=d(t.bundleName,L),i=[];t.items.forEach((e,t)=>{let r=n(e.variant_label),a=!!r,o=`ITEM ${t+1}: ${e.product_name}${a?` (${r})`:``} (${e.unit_qty}x @ Rp ${s(e.discounted_line_price)})`;i.push(...d(o,F?50:58))});let a=F?38:30,o=14+r.length*12+12,l=Math.max(a,14+r.length*12+1+i.length*10+4);(U+l>W&&(U>140||l<=687.89)||U+o>W)&&(U=H(!0)),ie(E,t.image,U);let u=U+14;for(let e of r)E.push(p(I,u,e,`F2`,10,[.067,.094,.153])),u+=12;E.push(h(42,28,U+14,String(e+1),`F4`,9,[.42,.447,.502])),E.push(m(z,U+14,`Rp ${s(Math.round(t.totalDiscounted/t.bundleQty))}`,`F1`,9.5,[.216,.255,.318])),E.push(h(423.28,40,U+14,`${t.bundleQty}x`,`F2`,9.5,[.067,.094,.153])),E.push(m(B,U+14,`Rp ${s(t.totalDiscounted)}`,`F2`,9.5,[.067,.094,.153]));let f=u+1;for(let e of i)f+12>W&&(f=H(!0)+14,U=f-14),E.push(p(I,f,e,`F1`,8,[.35,.38,.44])),f+=10;U=Math.max(U+(F?38:30),f+4),E.push(_(42,U,c,U,[.898,.906,.922],.7));continue}let r=t.item,i=d(r.product_name,L),a=n(r.variant_label),o=a?d(`Varian: ${a}`,R):[],l=r.custom_notes&&!/^Bundling:/i.test(r.custom_notes)?d(r.custom_notes,R+4):[],u=Array.isArray(r.serial_numbers)&&r.serial_numbers.length>0?d(`S/N Garansi: ${r.serial_numbers.join(`, `)}`,R+4):[],f=Math.max(F?38:30,14+i.length*12+o.length*11+l.length*10+u.length*10+4);U+f>W&&(U=H(!0)),ie(E,r.image,U);let g=U+14;for(let e of i)E.push(p(I,g,e,`F2`,10,[.067,.094,.153])),g+=12;for(let e of o)E.push(p(I,g,e,`F1`,8.5,[.42,.447,.502])),g+=11;let v=g;for(let e of l)E.push(p(I,v,e,`F1`,7.8,[.012,.412,.631])),v+=10;for(let e of u)E.push(p(I,v,e,`F2`,7.8,[.02,.45,.3])),v+=10;E.push(h(42,28,U+14,String(e+1),`F4`,9,[.42,.447,.502])),E.push(m(z,U+14,`Rp ${s(r.price)}`,`F1`,9.5,[.216,.255,.318])),E.push(h(423.28,40,U+14,String(r.quantity),`F2`,9.5,[.067,.094,.153])),E.push(m(B,U+14,`Rp ${s(r.subtotal)}`,`F2`,9.5,[.067,.094,.153])),U=Math.max(U+30,v+4),E.push(_(42,U,c,U,[.898,.906,.922],.7))}let G=[];e.bank_info&&G.push(...d(`Rekening Bank: ${e.bank_info}`,44));let oe=(G.length>0?26+G.length*13+14:0)+44,K=a(e.items),q=1;K&&(q+=3),e.discount_amount>0&&q++,(e.shipping_cost||0)>0&&q++;let J=46+q*16,ce=Math.max(oe,J)+68,Y=U+18+ce>805.89?H(!1)+10:U+18,X=Y;if(G.length>0){let e=26+G.length*13;E.push(g(42,X,281.204,e,[.976,.98,.984],[.898,.906,.922],.8)),E.push(p(52,X+15,`PETUNJUK PEMBAYARAN TRANSFER:`,`F2`,8.5,[.024,.373,.275]));let t=X+29;for(let e of G)E.push(p(52,t,e,`F1`,8.5,[.067,.094,.153])),t+=13;X+=e+14}E.push(g(42,X,148,44,[1,1,1],[.122,.161,.216],1.4)),E.push(h(42,148,X+12,`ALAT KOPI MALANG`,`F2`,7,[.42,.447,.502])),E.push(h(42,148,X+26,w?`* RESMI (LUNAS) *`:`* RESMI (PRE-BILL) *`,`F2`,9.5,[.024,.373,.275])),E.push(h(42,148,X+38,`MALANG - ${S}`,`F4`,6.8,[.612,.639,.686])),E.push(g(348.768,Y,204.512,J,[.976,.98,.984],[.898,.906,.922],.8));let Z=Y+18;if(K&&(E.push(p(360.768,Z,`Total Pesanan (Full):`,`F1`,9,[.294,.333,.388])),E.push(m(541.28,Z,`Rp ${s(K.totalFull)}`,`F2`,9,[.067,.094,.153])),Z+=16,E.push(p(360.768,Z,`DP Dibayar (${K.dpPercentLabel}):`,`F2`,9,[.012,.412,.631])),E.push(m(541.28,Z,`Rp ${s(K.dpPaid)}`,`F2`,9,[.012,.412,.631])),Z+=16,E.push(p(360.768,Z,`Sisa Pelunasan:`,`F2`,9,[.706,.325,.035])),E.push(m(541.28,Z,`Rp ${s(K.dpRemaining)}`,`F2`,9,[.706,.325,.035])),Z+=16),E.push(p(360.768,Z,`Subtotal:`,`F1`,9.5,[.294,.333,.388])),E.push(m(541.28,Z,`Rp ${s(e.subtotal)}`,`F2`,9.5,[.067,.094,.153])),Z+=16,e.discount_amount>0&&(E.push(p(360.768,Z,`Potongan Diskon:`,`F1`,9.5,[.016,.471,.341])),E.push(m(541.28,Z,`-Rp ${s(e.discount_amount)}`,`F2`,9.5,[.016,.471,.341])),Z+=16),(e.shipping_cost||0)>0){let t=`Ongkos Kirim${e.shipping_courier?` (${e.shipping_courier})`:``}:`;E.push(p(360.768,Z,u(t,24),`F1`,9.5,[.118,.251,.686])),E.push(m(541.28,Z,`Rp ${s(e.shipping_cost||0)}`,`F2`,9.5,[.118,.251,.686])),Z+=16}E.push(_(360.768,Z-4,541.28,Z-4,[.82,.835,.859],1.2)),E.push(p(360.768,Z+14,`TOTAL:`,`F2`,10.5,[.067,.094,.153])),E.push(m(541.28,Z+15,`Rp ${s(e.total_amount)}`,`F2`,14.5,[.067,.094,.153]));let le=Math.max(X+44+34,Y+J+34);E.push(_(42,le,c,le,[.898,.906,.922],.8)),E.push(h(42,511.28,le+16,`Terima kasih telah memesan di Alat Kopi Malang! Dokumen ini adalah faktur digital resmi format A4 yang diterbitkan oleh sistem POS Alat Kopi Malang.`,`F1`,8,[.612,.639,.686])),T.push(E);let ue=T.length,Q=[`<< /Type /Catalog /Pages 2 0 R >>`,``,`<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>`,`<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>`,`<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>`,`<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>`],de=[];for(let e of re){let t=Q.length+1;de.push(`/${e.name} ${t} 0 R`);let n=se(e.data.bytes);Q.push(`<< /Type /XObject /Subtype /Image /Width ${e.data.width} /Height ${e.data.height} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ${n.length} >>\nstream\n${n}\nendstream`)}let fe=de.length>0?` /XObject << ${de.join(` `)} >>`:``,pe=[];for(let e=0;e<ue;e++){let t=[...T[e]];ue>1&&t.push(m(c,819.89,`Halaman ${e+1} dari ${ue}`,`F1`,8,[.42,.447,.502]));let n=t.join(`
`),i=Q.length+1,a=Q.length+2;pe.push(`${i} 0 R`),Q.push(`<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${r.toFixed(2)} ${o.toFixed(2)}] /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R /F4 6 0 R >>${fe} >> /Contents ${a} 0 R >>`),Q.push(`<< /Length ${n.length} >>\nstream\n${n}\nendstream`)}Q[1]=`<< /Type /Pages /Kids [${pe.join(` `)}] /Count ${pe.length} >>`;let $=`%PDF-1.4
`,me=[];for(let e=0;e<Q.length;e++)me.push($.length),$+=`${e+1} 0 obj\n${Q[e]}\nendobj\n`;let he=$.length,ge=Q.length+1;$+=`xref\n0 ${ge}\n0000000000 65535 f \n`;for(let e of me)$+=`${String(e).padStart(10,`0`)} 00000 n \n`;$+=`trailer\n<< /Size ${ge} /Root 1 0 R >>\nstartxref\n${he}\n%%EOF`;let _e=new Uint8Array($.length);for(let e=0;e<$.length;e++)_e[e]=$.charCodeAt(e)&255;return _e}function ce(e){if(typeof window>`u`)return;let t=`Invoice-Alat-Kopi-Malang-${(e.customer_name||`Pelanggan`).replace(/[^a-zA-Z0-9_-]/g,`-`).replace(/-+/g,`-`).replace(/^-|-$/g,``)||`Pelanggan`}.pdf`;if((k()||/SanubariPOS-Android|wv|Android/i.test(navigator.userAgent||``))&&navigator.onLine)try{let n=JSON.stringify(e),r=O(new TextEncoder().encode(n)).replace(/\+/g,`-`).replace(/\//g,`_`).replace(/=+$/,``),i=`/pos/download-apk?invoice_pdf=1&payload=${encodeURIComponent(r)}`;if(/SanubariPOS-Android/i.test(navigator.userAgent||``)||k()){window.location.href=i;return}let a=document.createElement(`a`);a.href=i,a.download=t,document.body.appendChild(a),a.click(),document.body.removeChild(a);return}catch{}(async()=>{let n=J(e,await q(e.items)),r=new Blob([n],{type:`application/pdf`}),i=URL.createObjectURL(r),a=document.createElement(`a`);a.href=i,a.download=t,a.style.display=`none`,document.body.appendChild(a),a.click(),document.body.removeChild(a),window.setTimeout(()=>{URL.revokeObjectURL(i)},1e4)})()}export{te as A,V as C,ee as D,p as E,R as O,U as S,w as T,v as _,s as a,ce as b,ae as c,N as d,y as f,k as g,i as h,a as i,P as k,z as l,x as m,I as n,u as o,j as p,L as r,W as s,n as t,re as u,A as v,ne as w,oe as x,F as y};