@section('outline')
    <ol>
        <li><a href="#section-1">Recognise an arithmetic progression</a></li>
        <li><a href="#section-2">Find the nth term</a></li>
        <li><a href="#section-3">Sum of the first n terms</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Recognise an arithmetic progression</h2>
    <p>An arithmetic progression (AP) adds the same common difference d at every step. For 18, 14, 10, 6, …, the difference is −4. An AP can also be constant, with d = 0. The sequence 3, 6, 12, 24, … is not an AP because the successive differences are 3, 6 and 12.</p><p>Check every adjacent pair that is given. Knowing only the first two terms suggests an AP if the problem says the pattern continues with a fixed difference.</p>
</section>

<section id="section-2">
    <h2>Find the nth term</h2>
    <p>Let the first term be a. Getting to term n takes n − 1 steps of size d. Therefore <strong>aₙ = a + (n − 1)d</strong>. If a = 8 and d = 5, then a₁₄ = 8 + 13 × 5 = 73.</p><p><strong>Membership test.</strong> Is 79 in this AP? Solving 8 + 5(n − 1) = 79 gives n − 1 = 71/5. An index must be a positive integer, so 79 is not a term.</p><p><strong>Recover the progression.</strong> If a₄ = 12 and a₉ = 37, then (a + 8d) − (a + 3d) = 25. Hence d = 5 and a = −3.</p>
</section>

<section id="section-3">
    <h2>Sum of the first n terms</h2>
    <p>Write the sum once forwards (a to l) and once backwards (l to a), where l is the last term. Each aligned pair adds to a + l, and there are n pairs. Therefore 2Sₙ = n(a + l). The equivalent forms are <strong>Sₙ = n(a + l)/2</strong> and <strong>Sₙ = n[2a + (n − 1)d]/2</strong>.</p><p>For 12 rows of seats, the first has 16 seats and each later row has 3 more. The last row has 16 + 11 × 3 = 49. The total is 12(16 + 49)/2 = 390 seats. The 49 is one term and 390 is a sum.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>Find the 15th term of 50, 47, 44, …</li><li>Find the sum of the first 20 positive multiples of 7.</li><li>A student reads 12 pages on day 1 and 2 more pages on each successive day. How many pages are read in 9 days?</li></ol><p><strong>Answers.</strong> (1) 50 + 14(−3) = 8. (2) The last term is 140, so S₂₀ = 20(7 + 140)/2 = 1,470. (3) The day-9 count is 12 + 8 × 2 = 28, and S₉ = 9(12 + 28)/2 = 180 pages.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
