@section('outline')
    <ol>
        <li><a href="#section-1">Outcomes and events</a></li>
        <li><a href="#section-2">The complement rule</a></li>
        <li><a href="#section-3">Count a sample space carefully</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Outcomes and events</h2>
    <p>A random experiment has uncertain results. Its sample space S is the set of all possible outcomes. An event E is a selection of outcomes. If all individual outcomes in S are equally likely, <strong>P(E) = number of outcomes in E / number of outcomes in S</strong>.</p><p>On a fair six-sided die, the event “greater than 4” is {5, 6}, so its probability is 2/6 = 1/3. Probability runs from 0 for an impossible event to 1 for a certain one.</p><p class="takeaway"><strong>Choose equally likely outcomes.</strong> For two fair coin tosses, HH, HT, TH and TT each have probability 1/4. Grouping them into 0, 1 and 2 heads gives three possible counts, but those counts have probabilities 1/4, 1/2 and 1/4.</p>
</section>

<section id="section-2">
    <h2>The complement rule</h2>
    <p>The complement E′ contains all outcomes in S that are outside E. Since E and E′ together cover S and have no overlap, P(E′) = 1 − P(E). It is often easier to count what fails to happen.</p><p><strong>Worked example.</strong> Roll two fair dice. There are 36 ordered outcomes. To find the probability of at least one 6, count the opposite event: neither die shows 6. Each die then has five options, giving 25 outcomes, so the required probability is 1 − 25/36 = 11/36.</p>
</section>

<section id="section-3">
    <h2>Count a sample space carefully</h2>
    <p><strong>Cards.</strong> A standard deck without jokers has 52 cards, 13 per suit. Hearts and diamonds are red. The face cards are jack, queen and king in each suit. A uniformly drawn card has probability 6/52 = 3/26 of being a red face card, because each of the two red suits contributes three.</p><p><strong>Dice.</strong> When finding a sum, list the ordered pairs. A sum of 9 occurs as (3, 6), (4, 5), (5, 4) and (6, 3). Its probability is 4/36 = 1/9. Sums do not all have the same probability.</p><p><strong>Experimental comparison.</strong> If 11 fives occur in 50 die rolls, the experimental proportion is 11/50, while the theoretical probability for a fair die remains 1/6. A finite sample can vary.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>A bag holds 4 blue, 6 red and 5 green counters of identical shape and size. One is drawn uniformly. Find the probability that it is not red.</li><li>Two fair coins are tossed. What is the probability of exactly one head?</li><li>A card is drawn uniformly from a standard deck without jokers. What is the probability that it is a king or a heart?</li></ol><p><strong>Answers.</strong> (1) There are 9 nonred counters out of 15, giving 3/5. (2) HT and TH are two outcomes out of four, giving 1/2. (3) There are four kings and 13 hearts, with the king of hearts in both groups. Count it once: (4 + 13 − 1)/52 = 4/13.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
