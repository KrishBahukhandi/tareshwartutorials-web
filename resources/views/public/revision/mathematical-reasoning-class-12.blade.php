@section('outline')
    <ol>
        <li><a href="#section-1">Statements and connectives</a></li>
        <li><a href="#section-2">Implications and their relatives</a></li>
        <li><a href="#section-3">Quantifiers, proof and counterexample</a></li>
        <li><a href="#section-4">Check exactly what a theorem claims</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Supplementary Mathematics · Mathematical Reasoning is an older-edition topic outside the standalone Class XII units. The examples help test claims in calculus and algebra.</p>

@verbatim
<section id="section-1">
    <h2>Statements and connectives</h2>
    <p>A mathematical statement has a definite truth value. “7 is prime” is true and “7 is even” is false. An open sentence such as x + 2 = 5 needs a specified x or a quantifier to become a statement. The negation ¬p reverses the truth of p. The conjunction p ∧ q needs both parts true, whereas the inclusive disjunction p ∨ q needs at least one part true.</p><table><thead><tr><th>p</th><th>q</th><th>p ∧ q</th><th>p ∨ q</th><th>p ⇒ q</th></tr></thead><tbody><tr><td>T</td><td>T</td><td>T</td><td>T</td><td>T</td></tr><tr><td>T</td><td>F</td><td>F</td><td>T</td><td>F</td></tr><tr><td>F</td><td>T</td><td>F</td><td>T</td><td>T</td></tr><tr><td>F</td><td>F</td><td>F</td><td>F</td><td>T</td></tr></tbody></table>
</section>

<section id="section-2">
    <h2>Implications and their relatives</h2>
    <p>In p ⇒ q, p is a sufficient condition for q and q is a necessary condition for p. The converse is q ⇒ p. The inverse is ¬p ⇒ ¬q. The contrapositive ¬q ⇒ ¬p is equivalent to the original. For integers, being divisible by 4 implies being even. Being even does not imply being divisible by 4, as 6 shows. A biconditional p ⇔ q requires both implications.</p><p>De Morgan’s rules express ¬(p ∧ q) as ¬p ∨ ¬q and ¬(p ∨ q) as ¬p ∧ ¬q. They are useful when rewriting conditions and checking possible counterexamples.</p>
</section>

<section id="section-3">
    <h2>Quantifiers, proof and counterexample</h2>
    <p>The universal quantifier ∀ means for every, and ∃ means there exists. Specify the domain each time. The negation of ∀x P(x) is ∃x ¬P(x). The negation of ∃x P(x) is ∀x ¬P(x). For example the negation of “every integer has a positive square” is “there exists an integer whose square is zero or negative”, witnessed by zero.</p><p><strong>Proof by contrapositive.</strong> To prove that an integer n is even whenever n² is even, assume n is odd. Write n = 2k+1. Then n² = 4k²+4k+1 is odd. The contrapositive is true, so the original implication follows. A direct proof of existence can instead give an explicit example.</p>
</section>

<section id="section-4">
    <h2>Check exactly what a theorem claims</h2>
    <p>A conditional assertion can be true while its converse is false. If a function is differentiable at a point, it is continuous there. The converse fails at the origin for f(x) = |x|, which has different one-sided slopes.</p><p><strong>Worked example.</strong> An invertible matrix has nonzero determinant. A valid contrapositive is that a zero determinant rules out an inverse. An unrelated statement, such as the product of two matrices existing, tells you about dimensions and gives no guarantee of invertibility.</p><p>When reading a result, write the hypotheses first. Then write the conclusion. To disprove a universal claim, a single example must satisfy the hypotheses and fail the conclusion.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Negate “Every triangle in this set has a right angle.”</li><li>Write the converse and contrapositive of “If a quadrilateral is a square, then its diagonals are equal.”</li><li>Decide whether “All positive numbers x satisfy x² ≥ x” is true.</li><li>Show that the sum of two odd integers is even.</li></ol><p><strong>Answers.</strong> (1) There is a triangle in the set with no right angle. (2) Converse: equal diagonals imply a square. Contrapositive: unequal diagonals imply the quadrilateral is not a square. (3) False. Choose x = ½, since ¼ &lt; ½. (4) (2a+1)+(2b+1) = 2(a+b+1), a multiple of 2.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Maths_SecP2_2026-27.pdf">CBSE Maths curriculum, 2026–27</a></p>
</section>

@endverbatim
