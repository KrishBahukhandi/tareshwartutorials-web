@section('outline')
    <ol>
        <li><a href="#section-1">Describe and measure a reaction rate</a></li>
        <li><a href="#section-2">Rate law, order and molecularity</a></li>
        <li><a href="#section-3">Zero-order kinetics and its graph</a></li>
        <li><a href="#section-4">First-order kinetics and excess reactants</a></li>
        <li><a href="#section-5">Temperature, catalysts and collisions</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Chemistry · CBSE Unit 3. Notes, solved examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Describe and measure a reaction rate</h2>
    <p>Reaction rate measures how quickly composition changes. For aA + bB → cC + dD, the average rate at constant volume is r = −Δ[A]/(aΔt) = −Δ[B]/(bΔt) = Δ[C]/(cΔt) = Δ[D]/(dΔt). Negative signs turn reactant loss into a positive forward rate. Dividing by each coefficient gives the same reaction rate whichever species you track.</p>
    <p>On a concentration–time graph, average rate uses the slope of a secant over an interval. Instantaneous rate uses the tangent at one point. The initial rate is the limiting slope at the start. Common concentration-rate units are mol·L<sup>−1</sup>·s<sup>−1</sup>.</p>
    <p><strong>Worked example.</strong> For 2A → B, [A] falls from 0.60 M to 0.42 M in 30 s. A disappears at an average rate of 0.18/30 = 6.0 × 10<sup>−3</sup> M/s. The average reaction rate is half that value, 3.0 × 10<sup>−3</sup> M/s, which equals the average formation rate of B.</p>
</section>

<section id="section-2">
    <h2>Rate law, order and molecularity</h2>
    <p>A rate law such as r = k[A]<sup>m</sup>[B]<sup>n</sup> describes concentration dependence at a fixed temperature and set of conditions. The overall order is m + n. Order comes from experiment and can be zero, a whole number or a fraction. Molecularity counts the reacting entities in a single elementary step and is a positive whole number. A balanced overall equation gives stoichiometry. Use its coefficients as exponents only when the reaction is known to be a single elementary step for which the corresponding elementary rate law applies.</p>
    <table><thead><tr><th>Run</th><th>[A] (M)</th><th>[B] (M)</th><th>Initial r (M/s)</th></tr></thead><tbody><tr><td>1</td><td>0.10</td><td>0.10</td><td>2.0 × 10<sup>−4</sup></td></tr><tr><td>2</td><td>0.20</td><td>0.10</td><td>8.0 × 10<sup>−4</sup></td></tr><tr><td>3</td><td>0.10</td><td>0.20</td><td>4.0 × 10<sup>−4</sup></td></tr></tbody></table>
    <p><strong>Worked example.</strong> Comparing runs 1 and 2 gives 2<sup>m</sup> = 4, so m = 2. Runs 1 and 3 give 2<sup>n</sup> = 2, so n = 1. Thus r = k[A]²[B], with overall order 3. From run 1, k = 2.0 × 10<sup>−4</sup>/(0.10² × 0.10) = 0.20 L²·mol<sup>−2</sup>·s<sup>−1</sup>. In general, an order-N rate law has k units M<sup>1−N</sup>·s<sup>−1</sup> when rate is measured in M/s.</p>
</section>

<section id="section-3">
    <h2>Zero-order kinetics and its graph</h2>
    <p>For a single reactant A with disappearance rate −d[A]/dt = k, integration gives [A]<sub>t</sub> = [A]<sub>0</sub> − kt. A graph of [A]<sub>t</sub> against t is a straight line with intercept [A]<sub>0</sub> and slope −k. The zero-order model applies over the interval where the rate is constant. A saturated catalyst surface can show this behaviour over an appropriate concentration range.</p>
    <p>At half-life, [A]<sub>t</sub> = [A]<sub>0</sub>/2. Substitution gives t<sub>1/2</sub> = [A]<sub>0</sub>/(2k). A larger initial concentration therefore means a longer initial half-life. Each following halving interval gets shorter in the constant-rate model.</p>
    <p><strong>Worked example.</strong> At [A]<sub>0</sub> = 0.120 M and k = 0.00300 M/s, [A] after 25.0 s is 0.0450 M. The initial half-life is 0.120/(2 × 0.00300) = 20.0 s. Extrapolation reaches depletion at 40.0 s. The formula cannot describe a negative concentration after depletion.</p>
</section>

<section id="section-4">
    <h2>First-order kinetics and excess reactants</h2>
    <p>A first-order disappearance law −d[A]/dt = k[A] gives ln([A]<sub>0</sub>/[A]<sub>t</sub>) = kt, or k = (2.303/t) log<sub>10</sub>([A]<sub>0</sub>/[A]<sub>t</sub>). Plotting ln[A]<sub>t</sub> against t gives slope −k. A base-10 logarithm plot has slope −k/2.303. The half-life is (ln 2)/k and is independent of the initial concentration at fixed k.</p>
    <p><strong>Worked example.</strong> With k = 0.0200 min<sup>−1</sup>, t<sub>1/2</sub> = 0.693/0.0200 = 34.7 min. To reach one-quarter of the original concentration takes ln 4/0.0200 = 69.3 min, equal to two half-lives.</p>
    <p>In a pseudo-first-order reaction, one reactant is in such large excess that its concentration changes little during observation. If r = k[A][B] and [B] stays nearly constant, then r ≈ k<sub>obs</sub>[A] with k<sub>obs</sub> = k[B]. Use ester hydrolysis with water in excess as a conceptual example. The measured first-order behaviour applies under those conditions. If the excess changes, the observed rate constant can change.</p>
</section>

<section id="section-5">
    <h2>Temperature, catalysts and collisions</h2>
    <p>Concentration affects how often reacting species encounter one another. A finer solid can expose more surface in a heterogeneous reaction. Temperature changes the distribution of molecular energies. In collision theory, collisions lead to products only if the energy and orientation meet the reaction’s requirements. A catalyst provides an alternate pathway with a lower barrier and can accelerate approach to equilibrium. At the same temperature it leaves the thermodynamic equilibrium constant unchanged.</p>
    <p>The Arrhenius equation is k = A e<sup>−E<sub>a</sub>/RT</sup>. A is the pre-exponential factor and E<sub>a</sub> the activation energy. Plot ln k against 1/T in K<sup>−1</sup>. The slope is −E<sub>a</sub>/R and the intercept is ln A. When the mechanism and A can be treated as constant, ln(k<sub>2</sub>/k<sub>1</sub>) = (E<sub>a</sub>/R)(1/T<sub>1</sub> − 1/T<sub>2</sub>).</p>
    <p><strong>Worked example.</strong> The rate constant quadruples from 300 K to 330 K. Then E<sub>a</sub> = 8.314 ln(4)/(1/300 − 1/330) ≈ 38.0 kJ/mol. Use Kelvin for both temperatures and convert joules to kilojoules at the end.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>For A → 3P, [A] falls by 0.120 M in 20.0 s. Find the average reaction rate and the appearance rate of P.</li><li>Doubling [X] at fixed [Y] has no effect. Tripling [Y] at fixed [X] makes r nine times larger. Write a rate law and state the units of k.</li><li>A zero-order process starts at 0.40 M with k = 0.050 M/min. Calculate its initial half-life.</li><li>A first-order reaction has a half-life of 12.0 min. What percentage remains after 36.0 min?</li><li>An Arrhenius plot of ln k versus 1/T has slope −6.00 × 10<sup>3</sup> K. Find E<sub>a</sub>.</li></ol>
    <p><strong>Answers.</strong> (1) r = 0.120/20.0 = 6.00 × 10<sup>−3</sup> M/s and P appears three times as fast, 1.80 × 10<sup>−2</sup> M/s. (2) r = k[Y]², with k in L·mol<sup>−1</sup>·s<sup>−1</sup> for M/s. (3) 0.40/(2 × 0.050) = 4.0 min. (4) Three half-lives leave (1/2)³ = 12.5%. (5) E<sub>a</sub> = 6000 × 8.314 = 49.9 kJ/mol.</p><p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Chemistry_SecP2_2026-27.pdf#page=8">CBSE Chemistry curriculum, 2026–27</a> · <a href="https://www.ncert.nic.in/textbook/pdf/lech103.pdf">NCERT Chemistry Part I, Unit 3</a></p>
</section>

@endverbatim
