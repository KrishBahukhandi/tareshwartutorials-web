@section('outline')
    <ol>
        <li><a href="#section-1">Prime factorisation</a></li>
        <li><a href="#section-2">HCF and LCM</a></li>
        <li><a href="#section-3">Rational and irrational numbers</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Prime factorisation</h2>
    <p>A prime is an integer greater than 1 with exactly two positive divisors. The Fundamental Theorem of Arithmetic says each integer greater than 1 is a product of primes in a unique way, apart from the order. The number 1 is the empty product.</p><p>To factor 252, divide by 2 twice to get 63 and then by 3 twice to get 7. Thus 252 = 2² × 3² × 7. A factor tree may split 252 into 12 × 21 instead, but the final primes match.</p><p class="takeaway"><strong>Divisibility test.</strong> A number divides another if each of its prime exponents is at most the corresponding exponent in the other number. For example, 18 divides 252 because 18 = 2 × 3².</p>
</section>

<section id="section-2">
    <h2>HCF and LCM</h2>
    <p>The highest common factor uses the lower exponent of every prime. The least common multiple uses the higher one, counting a missing prime as exponent zero.</p><table><thead><tr><th>Number</th><th>Prime factorisation</th></tr></thead><tbody><tr><td>84</td><td>2² × 3 × 7</td></tr><tr><td>126</td><td>2 × 3² × 7</td></tr><tr><td>HCF</td><td>2 × 3 × 7 = 42</td></tr><tr><td>LCM</td><td>2² × 3² × 7 = 252</td></tr></tbody></table><p>For two positive integers, HCF × LCM equals their product. This follows because the smaller and larger exponents add to the sum of the original exponents for each prime.</p><p><strong>Choose the right operation.</strong> To make as many identical packs as possible from 84 stickers and 126 cards, use the HCF, 42 packs. If two signals flash every 84 and 126 seconds, their next simultaneous flash comes after the LCM, 252 seconds.</p>
</section>

<section id="section-3">
    <h2>Rational and irrational numbers</h2>
    <p>A rational number can be expressed as p/q for integers p and q with q ≠ 0. A rational decimal terminates or eventually repeats. An irrational number, such as √2, has a decimal expansion that neither terminates nor eventually repeats.</p><p><strong>Proof for √5.</strong> Suppose √5 = p/q in lowest terms with q &gt; 0. Squaring gives p² = 5q², so 5 divides p². By prime factorisation, 5 divides p. Write p = 5k. Then 25k² = 5q², giving q² = 5k², so 5 also divides q. This contradicts p and q being coprime. The same proof works with prime 2 or 3.</p><p><strong>Related expression.</strong> If 7 − 4√3 were rational, then [7 − (7 − 4√3)]/4 would also be rational. That expression equals √3, which is irrational.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>Find the HCF and LCM of 108 and 180.</li><li>Two maintenance checks repeat every 18 days and 30 days. If both occur today, when will both next occur?</li><li>Explain why 4 + √2 is irrational.</li></ol><p><strong>Answers.</strong> (1) 108 = 2² × 3³ and 180 = 2² × 3² × 5. HCF = 36 and LCM = 540. (2) LCM(18, 30) = 90 days. (3) Subtracting the rational number 4 would give a rational √2, a contradiction. To prove √2 is irrational, apply the lowest-terms argument with 2 in place of 5.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
