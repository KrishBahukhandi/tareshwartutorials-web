@section('outline')
    <ol>
        <li><a href="#section-1">System language and energy signs</a></li>
        <li><a href="#section-2">Enthalpy, calorimetry and reactions</a></li>
        <li><a href="#section-3">Hess’s law and worked example</a></li>
        <li><a href="#section-4">Entropy, Gibbs energy and equilibrium</a></li>
        <li><a href="#section-5">Gibbs energy and an electrochemical cell</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Chemistry foundation · Chemical Thermodynamics. The electrochemistry bridge applies Gibbs energy to Class XII cell potential.</p>

@verbatim
<section id="section-1">
    <h2>System language and energy signs</h2>
    <p>An open system exchanges matter and energy, a closed system exchanges energy but no matter, and an isolated system exchanges neither. Internal energy U, enthalpy H and entropy S are state functions. Heat q and work w depend on the path. In the chemistry convention, q is positive for heat absorbed by the system and w is positive for work done on it. Thus ΔU = q + w.</p><p>For pressure–volume work at constant external pressure, w = −P<sub>ext</sub>ΔV. A closed system absorbs 500 J of heat while expanding by 0.002 m³ against 100 kPa. Its work is −200 J and ΔU = +300 J.</p>
</section>

<section id="section-2">
    <h2>Enthalpy, calorimetry and reactions</h2>
    <p>H = U + PV. At constant pressure with pressure–volume work only, q<sub>p</sub> = ΔH. At constant volume with no other work, q<sub>v</sub> = ΔU. For ideal gas reactions at temperature T, ΔH = ΔU + Δn<sub>g</sub>RT, with Δn<sub>g</sub> = moles of gaseous products minus reactants as written.</p><p>In calorimetry, heating a mass m with specific heat capacity c changes its thermal energy by q = mcΔT when no phase change occurs. If a reaction warms 100 g of a water-like solution by 3.0 K and heat losses are negligible, the solution absorbs 100 × 4.18 × 3.0 = 1254 J. The reaction releases approximately 1.25 kJ under those conditions. Standard formation, combustion, atomisation and bond enthalpies refer to explicitly defined processes.</p>
</section>

<section id="section-3">
    <h2>Hess’s law and worked example</h2>
    <p>Because enthalpy depends on states, you can add reaction equations and their enthalpy changes. Reverse an equation and change the sign of ΔH. Multiply an equation by a factor and apply that factor to ΔH.</p><p>Suppose A → B has ΔH = +25 kJ/mol and A → C has ΔH = −40 kJ/mol. To find B → C, reverse the first step, then add the second. ΔH = −25 − 40 = −65 kJ/mol. In calculations from standard formation enthalpies, sum products minus reactants with their stoichiometric coefficients. In an estimate from bond enthalpies, sum bonds broken minus bonds formed.</p>
</section>

<section id="section-4">
    <h2>Entropy, Gibbs energy and equilibrium</h2>
    <p>Entropy relates to the number of accessible microscopic arrangements. At constant temperature and pressure use ΔG = ΔH − TΔS to judge whether a process is thermodynamically favoured in the forward direction. At the reaction’s actual composition, ΔG &lt; 0 favours forward progress and ΔG = 0 marks equilibrium. Standard reaction Gibbs energy can be related to the equilibrium constant by ΔG° = −RT ln K.</p><p>Spontaneity does not provide a reaction rate. For ΔH = +15 kJ/mol and ΔS = +60 J/(mol·K), ΔG at 300 K is 15 − 300(0.060) = −3 kJ/mol. In this simplified constant-ΔH and constant-ΔS treatment the sign changes at 250 K.</p>
</section>

<section id="section-5">
    <h2>Gibbs energy and an electrochemical cell</h2>
    <p>An electrochemical cell running reversibly at constant temperature and pressure connects Gibbs energy change to electrical work. For the cell reaction written in the spontaneous direction at standard conditions, ΔG° = −nFE°. The electron count n corresponds to the balanced reaction, and F is about 96,485 C/mol.</p><p><strong>Worked conversion.</strong> If n = 2 and E° = 0.50 V, ΔG° ≈ −96.5 kJ per mole of reaction as written. Doubling the balanced equation doubles n and ΔG°, while the cell potential stays 0.50 V.</p><p><strong>Check the sign.</strong> A positive E° corresponds to negative ΔG° for that direction. If the reaction is reversed, both signs reverse and the electron count is unchanged.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>A system releases 230 J of heat while 100 J of work is done on it. Find ΔU.</li><li>For A → B, ΔH = −18 kJ/mol. Find ΔH for 2B → 2A.</li><li>At 350 K a process has ΔH = −10.5 kJ/mol and ΔS = −30 J/(mol·K). Find ΔG.</li></ol><p><strong>Answers.</strong> (1) −230 + 100 = −130 J. (2) +36 kJ for the equation as written. (3) −10.5 − 350(−0.030) = 0 kJ/mol.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Chemistry_SecP2_2026-27.pdf">CBSE Chemistry curriculum, 2026–27</a></p>
</section>

@endverbatim
