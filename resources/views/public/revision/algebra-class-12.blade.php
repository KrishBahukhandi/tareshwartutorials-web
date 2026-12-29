@section('outline')
    <ol>
        <li><a href="#section-1">Complex numbers and inequalities</a></li>
        <li><a href="#section-2">Counting, permutations and combinations</a></li>
        <li><a href="#section-3">Binomial expansion</a></li>
        <li><a href="#section-4">Arithmetic and geometric means</a></li>
        <li><a href="#section-5">Matrices, determinants and systems of equations</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Mathematics (041) · Algebra covers Matrices and Determinants. The earlier counting, inequalities and series sections review Class XI foundations.</p>

@verbatim
<section id="section-1">
    <h2>Complex numbers and inequalities</h2>
    <p>Introduce i with i² = −1 to solve equations such as x² + 9 = 0, whose solutions are ±3i. A complex number z = a + bi is plotted at (a,b) in the Argand plane. Its conjugate is a − bi and its modulus is √(a²+b²). Multiply using i² = −1. For division by a nonzero complex number, multiply the numerator and denominator by the denominator’s conjugate.</p><p><strong>Example.</strong> (3 + i)/(1 − i) = (3 + i)(1 + i)/2 = 1 + 2i. For real inequalities, reverse the inequality sign when multiplying or dividing both sides by a negative number. For 5 − 3x ≤ 11, subtract 5 and divide by −3 to get x ≥ −2, represented by [−2,∞).</p>
</section>

<section id="section-2">
    <h2>Counting, permutations and combinations</h2>
    <p>For a method consisting of successive independent choices, multiply the number of options at each step. For mutually exclusive alternatives, add the possibilities. Selecting and ordering r distinct items from n gives nP<sub>r</sub> = n!/(n−r)!. If order does not matter, divide by r! to give nC<sub>r</sub> = n!/[r!(n−r)!]. Define 0! = 1.</p><p><strong>Example.</strong> A club of 8 can choose a president and treasurer in 8 × 7 = 56 ways because the roles differ. It can choose an unlabelled two-person team in 8C₂ = 28 ways. Also nC<sub>r</sub> = nC<sub>n−r</sub> because choosing the selected group fixes its complement.</p>
</section>

<section id="section-3">
    <h2>Binomial expansion</h2>
    <p>In (a+b)<sup>n</sup>, every term comes from choosing a or b from each of n factors. A term with r factors of b needs r positions chosen from n. This gives the general term nC<sub>r</sub>a<sup>n−r</sup>b<sup>r</sup> for r = 0, …, n. Pascal’s rule nC<sub>r</sub> = (n−1)C<sub>r</sub> + (n−1)C<sub>r−1</sub> follows by separating choices according to whether a particular position is included.</p><p><strong>Example.</strong> The coefficient of x³ in (2 + x)⁵ uses r = 3 and equals 5C₃ × 2² = 40.</p>
</section>

<section id="section-4">
    <h2>Arithmetic and geometric means</h2>
    <p>The arithmetic mean of a and b is (a+b)/2. For positive a,b, their geometric mean is √(ab). The arithmetic mean is at least the geometric mean since (√a − √b)² ≥ 0, with equality when a = b.</p><p>A geometric progression starts at a and multiplies by r each step. Its nth term is ar<sup>n−1</sup> and its first n terms sum to a(1−r<sup>n</sup>)/(1−r) when r ≠ 1. Derive this by subtracting r times the sum from the sum. When |r| &lt; 1 the infinite sum is a/(1−r). For 18 + 6 + 2 + …, the ratio is 1/3 and the total is 27.</p>
</section>

<section id="section-5">
    <h2>Matrices, determinants and systems of equations</h2>
    <p>For matrices, check dimensions before multiplying. If A has m rows and n columns, AB is defined when B has n rows. Multiplying row by column makes the order matter. A square matrix A is invertible exactly when det A ≠ 0.</p><p><strong>Worked example.</strong> For A = [[2, 1], [1, 3]], the determinant is 2(3) − 1(1) = 5. Its inverse is (1/5)[[3, −1], [−1, 2]]. To solve 2x + y = 7 and x + 3y = 11, multiply the inverse by the column [7, 11]. This gives [2, 3]. Check by substituting into both equations. Swapping rows reverses the determinant sign; adding a multiple of one row to another leaves it unchanged.</p><p><strong>Use the determinant thoughtfully.</strong> A zero determinant warns that the inverse method fails. Check whether the equations are inconsistent or dependent rather than declaring a single solution. Determinants also calculate triangle areas using coordinate rows with a final column of ones.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>Compute (2 − i)(3 + 2i).</li><li>Solve −4x − 5 &gt; 7 over ℝ.</li><li>How many five-person groups can be chosen from 9 people?</li><li>Find the coefficient of x² in (1 − 3x)⁴.</li><li>Find the fifth term and the infinite sum of 12 + 6 + 3 + ….</li></ol><p><strong>Answers.</strong> (1) 8 + i. (2) x &lt; −3. (3) 9C₅ = 126. (4) 4C₂ × 9 = 54. (5) 12/16 = ¾ and 12/(1 − ½) = 24.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Maths_SecP2_2026-27.pdf">CBSE Maths curriculum, 2026–27</a></p>
</section>

@endverbatim
