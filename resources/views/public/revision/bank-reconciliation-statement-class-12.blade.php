@section('outline')
    <ol>
        <li><a href="#section-1">Why two records disagree</a></li>
        <li><a href="#section-2">Sign logic from cash book to statement</a></li>
        <li><a href="#section-3">Worked reconciliation</a></li>
        <li><a href="#section-4">Reconcile after adjusting the cash book</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Accountancy foundation · Bank Reconciliation Statement. Accurate cash and bank balances are useful preparation for Class XII cash-flow analysis.</p>

@verbatim
<section id="section-1">
    <h2>Why two records disagree</h2>
    <p>The cash book’s bank column is the business record. The bank statement records transactions recognised by the bank. A cheque issued on 30 March can appear in the cash book that day and in the bank statement after presentation in April. Some items originate at the bank, such as fees, direct collections or interest. Errors can occur on either side. A bank reconciliation explains differences for a specific date.</p><p>Use bank balance from the firm’s viewpoint. A positive balance is favourable. An overdraft is negative. A bank statement may label entries from the bank’s point of view, so understand which way each item changes the firm’s money.</p>
</section>

<section id="section-2">
    <h2>Sign logic from cash book to statement</h2>
    <table><thead><tr><th>Event</th><th>Effect when starting from cash-book balance</th></tr></thead><tbody><tr><td>Issued cheque still unpresented</td><td>Add, because the business has reduced its record before the bank.</td></tr><tr><td>Deposited cheque awaiting collection</td><td>Subtract, because the business has increased its record before the bank.</td></tr><tr><td>Bank interest received or customer’s direct deposit recorded by bank only</td><td>Add the credit.</td></tr><tr><td>Bank fees, standing payment or dishonour recorded by bank only</td><td>Subtract the debit.</td></tr></tbody></table><p>Starting from the statement reverses these adjustments. Use a signed balance for an overdraft rather than trying to memorise an entirely separate sign table.</p>
</section>

<section id="section-3">
    <h2>Worked reconciliation</h2>
    <p>Start with cash book +₹28,000. An issued cheque ₹5,000 has yet to clear and a deposited cheque ₹4,500 has not been credited. The bank charged ₹250 and collected a customer’s ₹1,300 directly. Correct the cash book first for entries absent from it: ₹28,000 − ₹250 + ₹1,300 = ₹29,050. Leave the cheque timing differences for the reconciliation. Add ₹5,000 and subtract ₹4,500 to reach the bank statement balance ₹29,550.</p><p>Keeping corrections separate avoids changing the cash book for transactions it already recorded properly. A bank error is usually shown in the reconciliation until the bank corrects its own record.</p>
</section>

<section id="section-4">
    <h2>Reconcile after adjusting the cash book</h2>
    <p>Start with a favourable cash-book balance of ₹24,000. The bank has deducted ₹200 charges and credited ₹500 interest. Adjust the cash book first to ₹24,300. A cheque ₹6,000 issued but uncleared raises the likely statement balance relative to the adjusted book. A deposit ₹4,000 not yet credited lowers it. The statement should show ₹26,300.</p><p><strong>Reasoning check.</strong> Bank charges and interest are entries to make. Uncleared cheques and deposits in transit are timing differences. If the statement is overdrawn, represent it as a negative balance and keep the same arithmetic signs.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <h3>A signed cash-book overdraft is −₹12,000. An issued cheque of ₹3,000 is still unpresented. Find the statement balance.</h3><p>Add ₹3,000 to −₹12,000. The statement shows −₹9,000, an overdraft of ₹9,000.</p><h3>The cash book is ₹9,600 and an undocumented direct payment of ₹600 appears at the bank. Correct the cash book.</h3><p>Credit the bank column by ₹600. The revised figure is ₹9,000.</p><h3>Can the reconciliation replace the bank ledger?</h3><p>No. It explains timing and discrepancies as at one date. Current bookkeeping and supporting documents remain necessary.</p>
    <p class="source"><a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Accountancy_SecP2_2026-27.pdf">CBSE 2026–27 syllabus and learning outcomes</a></p>
</section>

@endverbatim
