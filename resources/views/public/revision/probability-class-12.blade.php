@section('outline')
    <ol>
        <li><a href="#section-1">Experiments, outcomes and events</a></li>
        <li><a href="#section-2">Axioms and event rules</a></li>
        <li><a href="#section-3">Counting and complementary events</a></li>
        <li><a href="#section-4">Conditional probability and Bayes’ theorem</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Mathematics (041) · Probability. The first sections review events and complements before conditional probability, Bayes’ theorem and random variables.</p>

@verbatim
<section id="section-1">
    <h2>Experiments, outcomes and events</h2>
    <p>A random experiment produces one outcome from a sample space S. An event is a subset of S. Two coins, recorded in order, give S = {HH, HT, TH, TT}. “Exactly one head” is {HT,TH}. “At least one head” also includes HH. For equally likely outcomes, the probability of A is |A|/|S|. Enumeration alone cannot justify equal likelihood when coins are biased or other outcomes are weighted.</p><p>Events A and B are mutually exclusive if A ∩ B = ∅. A collection is exhaustive when its union is S. Events can be exhaustive yet overlap. For a numbered die, rolling at most 4 and rolling at least 3 are collectively exhaustive and share outcomes 3 and 4.</p>
</section>

<section id="section-2">
    <h2>Axioms and event rules</h2>
    <p>Probabilities are nonnegative, P(S)=1, and probabilities of disjoint events add. These facts give P(∅)=0 and P(A<sup>c</sup>) = 1 − P(A). For any two events, P(A ∪ B) = P(A) + P(B) − P(A ∩ B). Subtract the intersection because the sum counts it twice. If A and B are mutually exclusive, the intersection term vanishes.</p><p><strong>Worked example.</strong> On a fair die, let A be rolling an even number and B be rolling at least 4. A = {2,4,6}, B = {4,5,6} and A ∩ B = {4,6}. Therefore P(A ∪ B) = 3/6 + 3/6 − 2/6 = 2/3. Its complement {1,3} has probability 1/3.</p>
</section>

<section id="section-3">
    <h2>Counting and complementary events</h2>
    <p>On two fair dice, the 36 ordered pairs are equally likely, but their sums are not. A sum of 7 has six pairs and probability 1/6. A sum of 2 has only (1,1) and probability 1/36. For three fair independent coin tosses, there are eight equally likely sequences. The complement of “at least one tail” is HHH, so the probability is 7/8.</p><p>When picking two items uniformly at random without replacement, use unordered pairs when order plays no role. If a bag has 5 red and 3 blue counters, there are 8C₂ = 28 equally likely pairs. Both red is 5C₂/28 = 10/28. Exactly one red has 5 × 3 = 15 favourable pairs, giving 15/28.</p>
</section>

<section id="section-4">
    <h2>Conditional probability and Bayes’ theorem</h2>
    <p>If P(B) &gt; 0, P(A | B) = P(A ∩ B)/P(B). The conditioning event reduces the sample space. The multiplication rule gives P(A ∩ B) = P(B)P(A | B). Independent events satisfy P(A | B) = P(A) when B has positive probability. Disjoint nonzero-probability events are dependent.</p><p><strong>Worked Bayes example.</strong> A factory has lines A and B making 60% and 40% of its products. Their defect rates are 1% and 3%. The chance a randomly chosen product is defective is 0.60(0.01) + 0.40(0.03) = 0.018. Given a defect, P(B | defect) = 0.012/0.018 = 2/3. The most productive line need not account for most defects.</p><p><strong>Optional extension · Random variables.</strong> For two fair independent coin tosses, let X count heads. X takes values 0, 1, 2 with probabilities 1/4, 1/2, 1/4. Its mean is 1, E[X²] is 1.5 and variance E[X²] − (E[X])² is 0.5. Verify that probabilities sum to 1 before calculating an expectation.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Find the probability of at least one six on two fair dice.</li><li>If P(A) = 0.4, P(B) = 0.5 and P(A ∪ B) = 0.7, find P(A ∩ B).</li><li>Two cards are chosen from five numbered 1 to 5. Find the probability that both are odd.</li><li>Can two nonempty events be exhaustive and mutually exclusive? Give an example.</li></ol><p><strong>Answers.</strong> (1) 1 − 25/36 = 11/36. (2) 0.4 + 0.5 − 0.7 = 0.2. (3) There are three odd cards, giving 3C₂/5C₂ = 3/10. (4) Yes. On a die, even and odd outcomes partition the sample space.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Maths_SecP2_2026-27.pdf">CBSE Maths curriculum, 2026–27</a></p>
</section>

@endverbatim
