@section('outline')
    <ol>
        <li><a href="#project">Consumer Rights project checklist</a></li>
        <li><a href="#marketplace">Consumers in the marketplace</a></li>
        <li><a href="#movement">The consumer movement</a></li>
        <li><a href="#rights">The six consumer rights</a></li>
        <li><a href="#labels">Labels and quality marks</a></li>
        <li><a href="#complaints">How redressal works</a></li>
        <li><a href="#practice">Practice questions and answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway"><strong>CBSE Class 10 project work, 2026–27.</strong> Consumer Rights is one of the Social Science project options. Use the <a href="#project">project checklist</a> to plan your own investigation, and follow your teacher’s instructions for the final submission.</p>

<div id="project" class="mt-8 scroll-mt-24 border-t border-(--line) pt-6 print:hidden" role="region" aria-labelledby="consumer-project-heading">
    <h2 id="consumer-project-heading">Consumer Rights project checklist</h2>
    <p><strong>Example research question.</strong> Can a shopper compare a packaged product’s price and quantity using only the information on its label?</p>
    <ol>
        <li><strong>Collect two examples.</strong> Choose two similar products of different sizes. Note the listed quantity, price and one other detail, such as the best-before date. You can use packaging already at home.</li>
        <li><strong>Compare what you found.</strong> Make a table with one row per product. If quantities differ, calculate the cost per 100 g by dividing the price by the weight in grams and multiplying by 100. Keep personal details out of any photos or receipts.</li>
        <li><strong>Connect your evidence to a right.</strong> Explain how the right to be informed helps someone compare the products. Identify one missing or hard-to-read detail, or explain which label makes comparison easier.</li>
        <li><strong>Write your conclusion.</strong> Answer your research question using one finding. Add one action a shopper can take, then list the labels or other sources you used.</li>
    </ol>
    <div class="mt-4 flex flex-wrap gap-3">
        <a class="button" href="{{ route('projects.consumer-rights') }}">Open project worksheet</a>
        <a class="button secondary" href="{{ route('projects.consumer-rights.download') }}"><x-icon name="download"/> Download free worksheet</a>
    </div>
    <p class="source"><a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/SocialScience_SecP1X_2026-27.pdf#page=2">CBSE Class 10 Social Science syllabus and project options</a></p>
</div>

<section id="marketplace">
    <h2>Consumers in the marketplace</h2>
    <p>A shop sells you a sealed packet marked 1 kg for Rs 100. At home you weigh the contents and find only 850 g. The missing 150 g amounts to 15% of what you paid for. How could you have discovered the shortage before opening the packet?</p>
    <p>The packer knew how much went in. You had to trust the label. This gap in information helps explain why even careful buyers need rules, inspections and a way to get their money back.</p>

    <h3>Who is a consumer?</h3>
    <p>A <strong>consumer</strong> buys goods or pays for services for use. A notebook is a good. A bus ride is a service. A child who uses a school bag bought by a parent with the parent’s permission can also be a consumer. Buying stock for resale generally falls outside this definition.</p>
    <p>The same person can play two roles. A baker produces bread for sale and acts as a consumer when paying for a haircut.</p>

    <h3>How can a buyer lose out?</h3>
    <ul>
        <li><strong>Short measure or adulteration.</strong> A trader supplies less than promised or mixes a cheaper substance into a product.</li>
        <li><strong>Defective goods or deficient services.</strong> A new zip breaks on first use, or a paid repair leaves the agreed work unfinished.</li>
        <li><strong>Unfair selling practices.</strong> A seller hides compulsory charges or advertises a feature the product lacks.</li>
    </ul>
    <p class="takeaway"><strong>Why might competition fail?</strong> A village with one shop offers little choice. Even in a city with many shops, buyers may have no way to test the purity of sealed food. Each problem gives the seller an advantage.</p>
</section>

<section id="movement">
    <h2>How consumers organised</h2>
    <p>Suppose a trader secretly adds an unauthorised Rs 5 fee to each of 200 bills. A single buyer might decide that recovering Rs 5 costs too much time. Together the buyers can document a pattern involving Rs 1,000. This is the economic case for collective action.</p>
    <h3>From individual complaints to public action</h3>
    <p>Food shortages, hoarding, black marketing and adulteration helped organise India’s consumer movement in the 1960s. Hoarding means holding back supplies to create scarcity. Black marketing involves selling outside legal channels, often at inflated prices. Both hurt families that cannot delay essential purchases.</p>
    <p>Voluntary groups collected complaints, tested products, published findings and persuaded officials to act. They also helped buyers prepare cases. Collective pressure made it harder for a powerful seller to dismiss an individual complaint.</p>

    <h3>Dates and their significance</h3>
    <table>
        <thead><tr><th>Year</th><th>What changed?</th></tr></thead>
        <tbody>
            <tr><th>1985</th><td>The United Nations adopted consumer protection guidelines. Governments gained a framework for national policies.</td></tr>
            <tr><th>1986</th><td>India’s Consumer Protection Act, often called <strong>COPRA</strong>, gave consumers a dedicated system for resolving disputes. India observes National Consumer Day on 24 December.</td></tr>
            <tr><th>2019-20</th><td>The Consumer Protection Act, 2019 replaced the 1986 law. Its main provisions took effect in 2020. It expressly covers online purchases and provides for mediation and action against misleading advertisements.</td></tr>
        </tbody>
    </table>
    <p class="takeaway"><strong>Why does the movement still matter?</strong> A law helps only when buyers know their rights, can gather evidence and have an affordable way to use it. Local groups can help with each step, especially where literacy or internet access is limited.</p>
</section>

<section id="rights">
    <h2>The six consumer rights</h2>
    <p>Think about buying a bicycle. Some rights help you decide what to buy. Others matter when the product fails or the seller ignores you.</p>
    <table>
        <thead><tr><th>Right</th><th>What it means in practice</th></tr></thead>
        <tbody>
            <tr><th>Safety</th><td>Consumers deserve protection from goods and services that endanger life or property. Faulty brakes can put a rider at risk even at an ordinary speed.</td></tr>
            <tr><th>Information</th><td>Buyers need accurate facts about the product, its quality, quantity, standard and price. A claim that a steel frame is aluminium misleads the buyer.</td></tr>
            <tr><th>Choice</th><td>Where alternatives are available, buyers should be free to compare them at competitive prices. A dealer who insists on selling an unwanted accessory with the bicycle restricts choice.</td></tr>
            <tr><th>To be heard</th><td>Consumers should have a forum where someone considers their interests. A dealer who refuses even to register a brake complaint denies the rider a hearing.</td></tr>
            <tr><th>Redressal</th><td>A buyer can seek a remedy for an unfair practice or a loss. Depending on the evidence, this could mean a repair, replacement, refund or compensation.</td></tr>
            <tr><th>Consumer education</th><td>People should have opportunities to learn how to use their rights. A school club that teaches students to check bills and report defects builds consumer awareness.</td></tr>
        </tbody>
    </table>

    <h3>Can one incident involve several rights?</h3>
    <p>Yes. A defective brake raises a <strong>safety</strong> issue. Refusing to listen raises a separate issue about <strong>being heard</strong>. Asking for the cost of the repair is a claim for <strong>redressal</strong>. Match each fact in the question to the right it illustrates.</p>
    <p class="takeaway"><strong>Information and RTI.</strong> A seller’s duty to give accurate product details differs from the Right to Information Act, 2005. RTI lets citizens seek records held by public authorities, such as an inspection report held by a government department, subject to legal exceptions.</p>
</section>

<section id="labels">
    <h2>Reading labels and quality marks</h2>
    <p>For a packaged product, start with the net quantity, maximum retail price (MRP), manufacturer or packer details and consumer contact information. Check ingredients, warnings, storage instructions and date markings where relevant. A shop can sell a packaged item below its MRP.</p>

    <h3>Worked example · Which pack costs less per gram?</h3>
    <table>
        <thead><tr><th>Pack</th><th>Price paid</th><th>Cost per 100 g</th></tr></thead>
        <tbody>
            <tr><th>A · 250 g</th><td>Rs 60</td><td>60 ÷ 250 × 100 = Rs 24</td></tr>
            <tr><th>B · 400 g</th><td>Rs 88</td><td>88 ÷ 400 × 100 = Rs 22</td></tr>
        </tbody>
    </table>
    <p>Pack B costs Rs 2 less per 100 g. Pack A still makes sense if Rs 60 is all the buyer can spend or if the extra food would spoil. Comparing unit prices makes the trade-off visible.</p>

    <h3>What does a quality mark tell you?</h3>
    <ul>
        <li><strong>ISI mark.</strong> On a certified product such as a pressure cooker, this indicates conformity with the relevant Indian Standard under the Bureau of Indian Standards (BIS) scheme.</li>
        <li><strong>AGMARK.</strong> It indicates a specified grade of an agricultural product, such as honey or ghee.</li>
        <li><strong>BIS hallmark.</strong> On gold jewellery, it gives assurance about the fineness or purity of the metal. Compare that purity with the invoice.</li>
    </ul>
    <p>Certification requirements vary by product. Some standards are compulsory and others are voluntary. A quality mark answers a specific question about a product. The buyer still needs to compare price, suitability and terms of sale.</p>
    <h3>What is the buyer responsible for?</h3>
    <p>Compare offers, read instructions, ask for a bill and report misleading claims. For a product sold by weight, watch the scale and check that the seller has allowed for the weight of the container. A buyer who spots a problem can alert other customers and the relevant authority.</p>
    <p class="takeaway"><strong>Online shopping.</strong> Save the product listing, seller’s details, delivery promise and order confirmation. A screenshot can establish what the seller offered even if the listing changes later.</p>
</section>

<section id="complaints">
    <h2>How redressal works</h2>
    <p>Imagine paying for a two-year music subscription. After six months the service stops. The company says you bought a six-month plan. Which document would settle the disagreement?</p>
    <h3>Build a complaint from evidence</h3>
    <ol>
        <li><strong>Establish the promise.</strong> Keep the invoice, order confirmation or advertisement showing the two-year term. A bank entry alone may show only the amount paid.</li>
        <li><strong>Record the failure.</strong> Save the error message and the date access ended. Keep copies of replies from the company.</li>
        <li><strong>Ask for a specific remedy.</strong> Explain the difference between the promised and actual service. Request restoration for the remaining 18 months or a refund for the unused period.</li>
        <li><strong>Seek help if necessary.</strong> A consumer organisation can help prepare a complaint. India’s National Consumer Helpline offers a way to raise the grievance before formal proceedings.</li>
    </ol>
    <h3>Who can decide a dispute?</h3>
    <p>Consumer Disputes Redressal Commissions operate at <strong>District, State and National</strong> levels. The applicable jurisdiction rules determine where a complaint begins. A consumer can present a case personally. Appeals are possible under the conditions laid down by law. Eligible disputes may also go to mediation if the parties agree.</p>
    <p>A commission can order remedies such as repair, replacement, repayment or compensation when the claim is established. The evidence and the nature of the loss matter.</p>
    <p class="takeaway"><strong>Distinguish the institutions.</strong> A consumer group supports buyers. A commission decides disputes. The Central Consumer Protection Authority (CCPA) addresses issues affecting consumers as a class, such as a misleading national advertising campaign.</p>
    <h3>Why do complaints still go unresolved?</h3>
    <p>Missing bills, travel costs, delays and unfamiliar procedures can discourage claims. Written receipts, local guidance and accessible complaint channels reduce these barriers. Reporting repeated failures also helps other buyers.</p>
</section>

<section id="practice">
    <h2>Practice questions and answers</h2>
    <h3>1. A seller supplies 850 g in a packet marked 1 kg. Which right is affected?</h3>
    <p>The right to information. The declared quantity is incorrect. Keep the packet, receipt and evidence of the short weight to seek a replacement or refund.</p>

    <h3>2. A shop sells a 500 g packet for Rs 95. Its MRP is Rs 100. Is the buyer being overcharged?</h3>
    <p>No. The marked price is the maximum retail price. The shop may charge less. To compare value with another brand, calculate the price per 100 g, which is Rs 19 here.</p>

    <h3>3. Give three reasons why buyers need protection even when many sellers compete.</h3>
    <p>Buyers may lack technical knowledge to detect defects. Sellers can hide charges or make claims that are difficult to verify. Finally, the cost of pursuing a small loss can exceed its value. Standards, disclosure rules and collective complaints address these problems.</p>

    <h3>4. How did the consumer movement change the position of buyers in India?</h3>
    <p>Shortages and dishonest trading left buyers with little bargaining power. Consumer groups gathered evidence, publicised abuses and helped individuals complain. Their pressure contributed to the 1986 Act and a dedicated redressal system. The 2019 law covers online purchases too. Groups still help buyers document failures and claim remedies.</p>

    <h3>5. A paid repair fails and the workshop ignores your emails. How would you present the case?</h3>
    <p>Identify a possible deficiency in service. Use the job sheet and invoice to establish the work promised, then show the continuing fault and unanswered messages. Explain how the right to be heard is affected. Ask for the repair to be completed or the charge refunded.</p>

    <p class="takeaway"><strong>Revision check.</strong> Cover the answers. Explain one right you use before buying, one you use after a problem arises and one piece of evidence linking the two.</p>
    <p class="source"><strong>Further reading</strong> · <a href="https://www.ncert.nic.in/textbook/pdf/jess205.pdf">NCERT, Understanding Economic Development, Chapter 5</a> · <a href="https://scdrc.delhi.gov.in/scdrc/new-consumer-protection-act-2019">Consumer Protection Act, 2019</a> · <a href="https://consumerhelpline.gov.in/public/about">National Consumer Helpline</a> · <a href="https://www.bis.gov.in/hallmarking-overview/hallmarking-faqs/hallmarking-faq/?lang=en">BIS hallmarking</a></p>
</section>
