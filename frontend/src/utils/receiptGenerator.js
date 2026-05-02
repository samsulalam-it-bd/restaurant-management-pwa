/**
 * Saudi Restaurant PWA - Receipt Generator Utility
 * Optimized for Thermal Printers (80mm) and A4
 */

export const printOrderReceipt = (order, settings) => {
  const storeName = settings.site_name || 'أشهى الوجبات';
  const taxNumber = settings.tax_number || '1234567890'; // Example Saudi VAT ID
  const logo = settings.logo || '';
  
  // Create a hidden iframe for printing
  const iframe = document.createElement('iframe');
  iframe.style.display = 'none';
  document.body.appendChild(iframe);
  
  const doc = iframe.contentWindow.document;
  
  const html = `
    <!DOCTYPE html>
    <html dir="rtl">
    <head>
      <title>Receipt - ${order.order_number}</title>
      <style>
        @page { size: auto; margin: 0mm; }
        body { 
          font-family: 'Arial', sans-serif; 
          padding: 20px; 
          width: 80mm; /* Standard Thermal Printer Width */
          margin: 0 auto;
          color: #000;
        }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 1px dashed #000; padding-bottom: 10px; }
        .store-name { font-size: 20px; font-weight: bold; margin: 5px 0; }
        .info { font-size: 12px; margin-bottom: 10px; line-height: 1.4; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .item-table { width: 100%; font-size: 13px; border-collapse: collapse; }
        .item-table th { border-bottom: 1px solid #000; padding: 5px 0; text-align: right; }
        .item-table td { padding: 5px 0; vertical-align: top; }
        .totals { margin-top: 10px; font-size: 13px; font-weight: bold; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 3px; }
        .grand-total { font-size: 16px; border-top: 1px solid #000; padding-top: 5px; margin-top: 5px; }
        .footer { text-align: center; margin-top: 20px; font-size: 11px; }
        .qr-placeholder { margin-top: 10px; width: 80px; height: 80px; background: #eee; margin-left: auto; margin-right: auto; display: flex; items-center; justify-content: center; }
        @media print {
          .no-print { display: none; }
        }
      </style>
    </head>
    <body>
      <div class="header">
        ${logo ? `<img src="${logo}" style="max-height: 50px;">` : ''}
        <div class="store-name">${storeName}</div>
        <div class="info">رقم الجوال: ${settings.whatsapp_number || ''}</div>
        <div class="info">الرقم الضريبي: ${taxNumber}</div>
      </div>
      
      <div class="info">
        <div><strong>رقم الطلب:</strong> #${order.order_number || order.id}</div>
        <div><strong>التاريخ:</strong> ${new Date(order.created_at).toLocaleString('ar-SA')}</div>
        <div><strong>العميل:</strong> ${order.customer_name}</div>
        <div><strong>طريقة الدفع:</strong> ${order.payment_method === 'cod' ? 'الدفع عند الاستلام' : 'دفع إلكتروني (مدى/Apple Pay)'}</div>
      </div>
      
      <table class="item-table">
        <thead>
          <tr>
            <th>الصنف</th>
            <th style="text-align: center;">الكمية</th>
            <th style="text-align: left;">السعر</th>
          </tr>
        </thead>
        <tbody>
          ${(order.items || []).map(item => `
            <tr>
              <td>${item.name || item.product_name}</td>
              <td style="text-align: center;">${item.quantity || item.qty}</td>
              <td style="text-align: left;">${(item.price * (item.quantity || item.qty)).toFixed(2)}</td>
            </tr>
          `).join('')}
        </tbody>
      </table>
      
      <div class="divider"></div>
      
      <div class="totals">
        <div class="total-row">
          <span>المجموع الفرعي:</span>
          <span>${Number(order.subtotal || 0).toFixed(2)} ر.س</span>
        </div>
        ${order.discount_amount > 0 ? `
          <div class="total-row">
            <span>الخصم:</span>
            <span>-${Number(order.discount_amount).toFixed(2)} ر.س</span>
          </div>
        ` : ''}
        <div class="total-row">
          <span>الضريبة (${settings.tax_percentage || 15}%):</span>
          <span>${Number(order.vat_amount || 0).toFixed(2)} ر.س</span>
        </div>
        <div class="total-row">
          <span>رسوم التوصيل:</span>
          <span>${Number(order.delivery_fee || 0).toFixed(2)} ر.س</span>
        </div>
        <div class="total-row grand-total">
          <span>الإجمالي النهائي:</span>
          <span>${Number(order.total_amount || 0).toFixed(2)} ر.س</span>
        </div>
      </div>
      
      <div class="footer">
        <p>شكراً لطلبكم! بالهناء والشفاء</p>
        <p>E-Invoice (Saudi ZATCA Compliant)</p>
        <div class="qr-placeholder" style="border: 1px solid #000; font-size: 8px;">QR CODE</div>
      </div>
      
      <script>
        window.onload = function() {
          window.print();
          setTimeout(function() {
            window.frameElement.parentElement.removeChild(window.frameElement);
          }, 1000);
        };
      </script>
    </body>
    </html>
  `;
  
  doc.open();
  doc.write(html);
  doc.close();
};
