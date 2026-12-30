@section('outline')
    <ol>
        <li><a href="#section-1">Types and concentration of solutions</a></li>
        <li><a href="#section-2">Solubility and Henry’s law</a></li>
        <li><a href="#section-3">Raoult’s law and deviations</a></li>
        <li><a href="#section-4">Four colligative properties</a></li>
        <li><a href="#section-5">Molar mass and the van ’t Hoff factor</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Chemistry · CBSE Unit 1. Notes, solved examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Types and concentration of solutions</h2>
    <p>A solution is homogeneous throughout a single phase. Its solvent usually determines the phase of the solution and commonly makes up the larger share. Air is a gas solution, carbonated water contains a gas dissolved in a liquid, and an alloy such as brass can be a solid solution.</p>
    <table><thead><tr><th>Measure</th><th>How to calculate it</th><th>Useful check</th></tr></thead><tbody><tr><td>Mass %, volume %, mass/volume %</td><td>Component mass ÷ solution mass × 100, component volume ÷ solution volume × 100, or grams of solute per 100 mL of solution.</td><td>Match the percentage to its stated basis.</td></tr><tr><td>Parts per million</td><td>Component amount ÷ total amount × 10<sup>6</sup> on the same mass, volume or mole basis.</td><td>1 mg per kg is 1 ppm by mass.</td></tr><tr><td>Mole fraction, x</td><td>Moles of one component ÷ total moles.</td><td>The mole fractions sum to 1.</td></tr><tr><td>Molarity, M</td><td>Moles of solute per litre of solution.</td><td>Volume, and hence M, can change with temperature.</td></tr><tr><td>Molality, m</td><td>Moles of solute per kilogram of solvent.</td><td>Mass offers a temperature-independent basis for a fixed composition.</td></tr></tbody></table>
    <p><strong>Worked example.</strong> A solution contains 18.0 g glucose in 180 g water and occupies 200 mL. The solute amount is 18.0/180 = 0.100 mol. Molarity is 0.100/0.200 = 0.500 mol/L and molality is 0.100/0.180 = 0.556 mol/kg. Water contributes about 10.0 mol, so x<sub>glucose</sub> = 0.100/10.100 = 0.00990. Mass percent is 18.0/198 × 100 = 9.09%.</p>
</section>

<section id="section-2">
    <h2>Solubility and Henry’s law</h2>
    <p>At a specified temperature, a saturated solution is at equilibrium with excess undissolved solute. A solution with less dissolved solute is unsaturated. A supersaturated solution contains more than the equilibrium amount and can crystallise when disturbed. The polarity of the components affects solubility. Attraction between solute and solvent competes with attractions within each separate substance.</p>
    <p>For a dilute gas solution at fixed temperature, Henry’s law in the NCERT convention is p = K<sub>H</sub>x, where p is the gas’s partial pressure above the solution and x is its dissolved mole fraction. At the same p and temperature, a gas with larger K<sub>H</sub> has lower x. Many gases are less soluble on warming at constant pressure. Opening a carbonated drink lowers the pressure of carbon dioxide above it, so dissolved gas escapes towards a new equilibrium.</p>
    <p><strong>Worked example.</strong> In a model system, K<sub>H</sub> = 1.60 × 10<sup>3</sup> bar. At a gas partial pressure of 3.20 bar, x = 3.20/1600 = 2.00 × 10<sup>−3</sup>. Halving the partial pressure halves that mole fraction at the same temperature within the range of the law.</p>
</section>

<section id="section-3">
    <h2>Raoult’s law and deviations</h2>
    <p>For an ideal mixture, the partial vapour pressure of volatile component A is p<sub>A</sub> = x<sub>A</sub>p°<sub>A</sub>. Here x<sub>A</sub> is its liquid mole fraction and p°<sub>A</sub> is the pure liquid vapour pressure at the same temperature. The partial pressures add to give total pressure. The vapour mole fraction is y<sub>A</sub> = p<sub>A</sub>/p<sub>total</sub>.</p>
    <p><strong>Worked example.</strong> Suppose x<sub>A</sub> = 0.40, p°<sub>A</sub> = 80 kPa and p°<sub>B</sub> = 30 kPa. Then p<sub>A</sub> = 32 kPa, p<sub>B</sub> = 18 kPa and total pressure is 50 kPa. The vapour has y<sub>A</sub> = 0.64, so it is richer in the more volatile component A than the liquid is.</p>
    <p>An ideal solution has ΔH<sub>mix</sub> = 0 and ΔV<sub>mix</sub> = 0. Positive deviations occur when components escape into vapour more readily than the ideal law predicts, often because unlike attractions are weaker. Ethanol and water show positive deviation and form a minimum-boiling azeotrope. Stronger unlike attractions can give negative deviation, as in chloroform and acetone. Strong enough negative deviation can produce a maximum-boiling azeotrope. At an azeotropic composition, liquid and vapour have the same composition, which limits separation by simple fractional distillation.</p>
</section>

<section id="section-4">
    <h2>Four colligative properties</h2>
    <p>For dilute solutions, colligative effects depend on the effective concentration of dissolved particles. For a nonvolatile solute, the solvent vapour pressure falls because its mole fraction is below 1. The solution then needs a higher temperature to boil at the same external pressure and reaches equilibrium with solid solvent at a lower freezing temperature.</p>
    <table><thead><tr><th>Effect</th><th>Dilute solution relation</th><th>Meaning</th></tr></thead><tbody><tr><td>Relative vapour-pressure lowering</td><td>(p°<sub>solvent</sub> − p<sub>solvent</sub>)/p°<sub>solvent</sub> = x<sub>solute particles</sub></td><td>Use the solvent’s partial pressure and a nonvolatile solute.</td></tr><tr><td>Boiling-point elevation</td><td>ΔT<sub>b</sub> = iK<sub>b</sub>m</td><td>ΔT<sub>b</sub> = T<sub>b, solution</sub> − T°<sub>b</sub>.</td></tr><tr><td>Freezing-point depression</td><td>ΔT<sub>f</sub> = iK<sub>f</sub>m</td><td>ΔT<sub>f</sub> = T°<sub>f</sub> − T<sub>f, solution</sub>.</td></tr><tr><td>Osmotic pressure</td><td>π = iCRT</td><td>C is solute molarity before counting extra particles. Use Kelvin and compatible pressure units.</td></tr></tbody></table>
    <p>Osmosis takes solvent across a semipermeable membrane towards the more concentrated solution when both sides start at equal pressure. Osmotic pressure is the extra pressure on that solution that just stops the net flow. When an applied pressure exceeds the osmotic pressure difference, reverse osmosis drives solvent towards the dilute side. Osmotic pressure can measure large molar masses because the effect is measurable at room temperature without heating or freezing.</p>
</section>

<section id="section-5">
    <h2>Molar mass and the van ’t Hoff factor</h2>
    <p>The van ’t Hoff factor i compares an observed colligative effect with the value expected for the same concentration of intact, independent solute particles. Dissociation increases the effective number of particles and usually gives i &gt; 1. Association gives i &lt; 1. Apparent molar mass found by assuming i = 1 equals true molar mass divided by i.</p>
    <p>For dissociation into ν particles per formula unit with degree α, i = 1 + (ν − 1)α. For association into clusters of n molecules, i = 1 − α(1 − 1/n). Real ionic solutions can depart from these simple particle counts because ions interact.</p>
    <p><strong>Worked example.</strong> A 0.100 mol/kg calcium chloride solution gives ΔT<sub>f</sub> = 0.465 K. With K<sub>f</sub>(water) = 1.86 K·kg/mol, i = 0.465/(1.86 × 0.100) = 2.50. Taking ν = 3 in the idealised dissociation model, α = (2.50 − 1)/2 = 0.75. The theoretical complete-dissociation limit is i = 3.</p>
    <p><strong>Molar mass example.</strong> A 2.00 g sample of a non-associating solute occupies 0.250 L of solution at 298 K and has π = 0.0330 bar. From πV = (mass/molar mass)RT, the molar mass is (2.00 × 0.08314 × 298)/(0.0330 × 0.250) ≈ 6.01 × 10<sup>3</sup> g/mol.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>Find the molality of 9.0 g glucose in 100 g water.</li><li>At the same partial pressure, gas X has twice the K<sub>H</sub> of gas Y. Compare their dissolved mole fractions.</li><li>A nonvolatile solute has x = 0.050 in an ideal solution. The pure solvent vapour pressure is 40.0 kPa. Find the solution vapour pressure.</li><li>A 0.200 mol/kg aqueous nonelectrolyte has K<sub>f</sub> = 1.86 K·kg/mol. Find the freezing point if pure water freezes at 0.00 °C.</li><li>When 60% of a solute associates into dimers, find i. Is its apparent molar mass higher or lower than the true value?</li></ol>
    <p><strong>Answers.</strong> (1) (9.0/180)/0.100 = 0.50 mol/kg. (2) x<sub>X</sub> = x<sub>Y</sub>/2 since x = p/K<sub>H</sub>. (3) 0.950 × 40.0 = 38.0 kPa. (4) ΔT<sub>f</sub> = 0.372 K, so T<sub>f</sub> = −0.372 °C. (5) i = 1 − 0.60(1 − 1/2) = 0.70. The apparent mass is higher by a factor of 1/0.70 ≈ 1.43.</p><p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Chemistry_SecP2_2026-27.pdf#page=8">CBSE Chemistry curriculum, 2026–27</a> · <a href="https://www.ncert.nic.in/textbook/pdf/lech101.pdf">NCERT Chemistry Part I, Unit 1</a></p>
</section>

@endverbatim
