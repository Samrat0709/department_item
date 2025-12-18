// ===============================
// GST Filing Auto Calculation Script
// ===============================

document.addEventListener("DOMContentLoaded", () => {
  const placeOfSupply = document.getElementById("placeOfSupply");
  const isExport = document.getElementById("isExport");

  const taxableValue = document.getElementById("taxableValue");
  const cgstAmount = document.getElementById("cgstAmount");
  const sgstAmount = document.getElementById("sgstAmount");
  const igstAmount = document.getElementById("igstAmount");
  const totalTax = document.getElementById("totalTax");
  const lateFee = document.getElementById("lateFee");
  const itcAvailable = document.getElementById("itcAvailable");
  const itcClaimed = document.getElementById("itcClaimed");
  const netTaxPayable = document.getElementById("netTaxPayable");
  const taxTypeInfo = document.getElementById("taxTypeInfo");
  const domesticTaxSection = document.getElementById("domesticTaxSection");

  // ===============================
  // GST Calculation Core Function
  // ===============================
  function calculateGST() {
    const place = placeOfSupply.value;
    const exportVal = isExport.value;
    const taxable = parseFloat(taxableValue.value) || 0;
    const lateFeeVal = parseFloat(lateFee.value) || 0;

    let cgst = 0, sgst = 0, igst = 0, total = 0;

    if (exportVal === "yes" || place === "export") {
      // Export - Zero Rated
      cgst = sgst = igst = total = 0;
      taxTypeInfo.innerHTML = "Export of Services - Zero Rated (No GST)";
      domesticTaxSection.style.opacity = 0.6;
    } else if (place === "Tamil Nadu") {
      // Same state → CGST + SGST
      cgst = taxable * 0.09;
      sgst = taxable * 0.09;
      igst = 0;
      total = cgst + sgst;
      taxTypeInfo.innerHTML = "Intra-state Supply (CGST + SGST @ 9% each)";
      domesticTaxSection.style.opacity = 1;
    } else if (place) {
      // Other state → IGST
      cgst = sgst = 0;
      igst = taxable * 0.18;
      total = igst;
      taxTypeInfo.innerHTML = "Inter-state Supply (IGST @ 18%)";
      domesticTaxSection.style.opacity = 1;
    } else {
      taxTypeInfo.innerHTML = "Select Place of Supply to determine GST type";
      domesticTaxSection.style.opacity = 0.6;
    }

    cgstAmount.value = cgst.toFixed(2);
    sgstAmount.value = sgst.toFixed(2);
    igstAmount.value = igst.toFixed(2);
    totalTax.value = total.toFixed(2);

    calculateNetPayable();
  }

  // ===============================
  // ITC & Net Tax Payable
  // ===============================
  function calculateNetPayable() {
    const totalTaxVal = parseFloat(totalTax.value) || 0;
    const lateFeeVal = parseFloat(lateFee.value) || 0;
    const itcAvail = parseFloat(itcAvailable.value) || 0;
    const itcClaim = parseFloat(itcClaimed.value) || 0;

    const effectiveITC = Math.min(itcAvail, itcClaim);
    const payable = Math.max(0, (totalTaxVal - effectiveITC) + lateFeeVal);

    netTaxPayable.value = payable.toFixed(2);
  }

  // ===============================
  // ITC Suggestion Auto-fill (optional)
  // ===============================
  const itcInputs = document.querySelectorAll(".itc-input");
  itcInputs.forEach(input => {
    input.addEventListener("input", () => {
      let total = 0;
      itcInputs.forEach(el => total += parseFloat(el.value) || 0);
      itcAvailable.value = total.toFixed(2);
      calculateNetPayable();
    });
  });

  // ===============================
  // Event Listeners
  // ===============================
  [
    placeOfSupply,
    isExport,
    taxableValue,
    lateFee,
    itcAvailable,
    itcClaimed
  ].forEach(el => el && el.addEventListener("input", calculateGST));

  // Trigger default calculation on load
  calculateGST();
});
