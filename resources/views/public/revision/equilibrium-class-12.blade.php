@section('outline')
    <ol>
        <li><a href="#section-1">Dynamic balance and equilibrium constants</a></li>
        <li><a href="#section-2">Changing conditions</a></li>
        <li><a href="#section-3">Acids, bases, pH and buffers</a></li>
        <li><a href="#section-4">Reaction quotients in electrochemistry</a></li>
        <li><a href="#section-5">Solubility equilibria and practice</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Chemistry foundation · Equilibrium. Compare its reaction-quotient method with the Class XII Nernst equation.</p>

@verbatim
<section id="section-1">
    <h2>Dynamic balance and equilibrium constants</h2>
    <p>At equilibrium in a closed system, forward and reverse processes occur at equal rates and measured composition is constant. At a fixed temperature, the equilibrium constant expresses the equilibrium ratio using activities. In common introductory dilute examples, use concentrations relative to their standard concentration. For aA + bB ⇌ cC + dD, K<sub>c</sub> has products [C]<sup>c</sup>[D]<sup>d</sup> above reactants [A]<sup>a</sup>[B]<sup>b</sup>. Pure solids and pure liquids have activity one in a heterogeneous equilibrium and are omitted.</p><p>Calculate Q with current amounts using the same expression. Q &lt; K favours net forward reaction and Q &gt; K favours net reverse reaction. For ideal gas school-level relations using consistent pressure and concentration conventions, K<sub>p</sub> = K<sub>c</sub>(RT)<sup>Δn</sup>, with Δn the gaseous product minus reactant coefficient sum.</p>
</section>

<section id="section-2">
    <h2>Changing conditions</h2>
    <p>Adding a reactant usually lowers Q and drives the equilibrium towards products. Increasing pressure by decreasing volume favours the side with fewer gas molecules when the gas coefficient totals differ. Raising temperature favours the endothermic direction. Temperature changes K, while adding a catalyst accelerates both approaches to equilibrium without changing K.</p><p><strong>Worked example.</strong> For A ⇌ 2B, suppose K<sub>c</sub> = 0.40, [A] = 0.20 M and [B] = 0.10 M. Q = 0.10²/0.20 = 0.05. Because Q &lt; K, B increases until equilibrium. Halving the reaction volume instantly doubles both concentrations and raises Q to 0.10, still below K for these starting values.</p>
</section>

<section id="section-3">
    <h2>Acids, bases, pH and buffers</h2>
    <p>A Brønsted acid donates a proton and a Brønsted base accepts it. A Lewis acid accepts an electron pair and a Lewis base donates it. For dilute solutions, pH ≈ −log₁₀[H₃O⁺]. At 25 °C, K<sub>w</sub> ≈ 10⁻¹⁴ and pH + pOH ≈ 14. A strong acid dissociates nearly completely. Weak acid HA only partly dissociates, giving K<sub>a</sub> ≈ [H₃O⁺][A⁻]/[HA].</p><p>A buffer contains appreciable quantities of a weak acid and its conjugate base, or a weak base and its conjugate acid. For a weak-acid buffer, pH ≈ pK<sub>a</sub> + log₁₀([A⁻]/[HA]). At equal concentrations, pH is approximately pK<sub>a</sub>. A common ion generally reduces the dissociation of a weak electrolyte. Hydrolysis of a salt ion can make the solution acidic or basic.</p>
</section>

<section id="section-4">
    <h2>Reaction quotients in electrochemistry</h2>
    <p>Build Q from species whose activities vary and use the stoichiometric coefficients as exponents. For Zn(s) + Cu²⁺(aq) → Zn²⁺(aq) + Cu(s), the pure solids have unit activity. A classroom approximation is Q = [Zn²⁺]/[Cu²⁺] with concentrations relative to their standard state.</p><p><strong>Worked example.</strong> At 298 K, if Q = 100, E = E° − (0.0592/2) log₁₀(100) = E° − 0.0592 V. If Q = 0.01, E = E° + 0.0592 V. The concentration ratio, rather than the presence of extra solid metal, changes the calculated voltage.</p><p>At equilibrium, Q = K and the net cell reaction has no driving potential. Keep the balanced reaction and chosen direction visible when writing the quotient.</p>
</section>

<section id="section-5">
    <h2>Solubility equilibria and practice</h2>
    <p>For MX(s) ⇌ M⁺ + X⁻, K<sub>sp</sub> ≈ [M⁺][X⁻]. If s is the idealised molar solubility in pure water in the absence of other reactions, K<sub>sp</sub> = s². For MX₂ dissolving as M²⁺ + 2X⁻, K<sub>sp</sub> = s(2s)² = 4s³. Compare the ionic product Q<sub>sp</sub> with K<sub>sp</sub> to predict when precipitation is thermodynamically favoured.</p><ol><li>Find the pH of 0.0010 M HCl treated as fully dissociated.</li><li>For a buffer with pK<sub>a</sub> = 4.8 and [A⁻]/[HA] = 10, estimate pH.</li><li>Find s for a 1:1 salt with K<sub>sp</sub> = 9.0 × 10⁻⁸ in pure water under the assumptions above.</li></ol><p><strong>Answers.</strong> (1) 3.0. (2) 5.8. (3) 3.0 × 10⁻⁴ mol/L.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Chemistry_SecP2_2026-27.pdf">CBSE Chemistry curriculum, 2026–27</a></p>
</section>

@endverbatim
