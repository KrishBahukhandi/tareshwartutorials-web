@section('outline')
    <ol>
        <li><a href="#section-1">Cell diagrams, electrodes and signs</a></li>
        <li><a href="#section-2">Nernst equation and reaction quotient</a></li>
        <li><a href="#section-3">Electrical work, Gibbs energy and equilibrium</a></li>
        <li><a href="#section-4">Ionic conductance and Kohlrausch’s law</a></li>
        <li><a href="#section-5">Electrolysis, batteries and corrosion</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Chemistry · CBSE Unit 2. Notes, solved examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Cell diagrams, electrodes and signs</h2>
    <p>Electrochemistry studies electron transfer and its connection to electric energy. In a galvanic cell, a spontaneous redox reaction delivers energy to an external circuit. In an electrolytic cell, an external supply drives a reaction. The anode is always the site of oxidation and the cathode is always the site of reduction. In a simple working galvanic cell the anode is negative and the cathode positive. In a simple electrolytic cell their polarities are reversed.</p>
    <p>The Daniell cell can be written Zn(s) | Zn<sup>2+</sup>(aq) || Cu<sup>2+</sup>(aq) | Cu(s). Write oxidation on the left (Zn → Zn<sup>2+</sup> + 2e<sup>−</sup>) and reduction on the right (Cu<sup>2+</sup> + 2e<sup>−</sup> → Cu). Electrons travel externally from zinc to copper. In the salt bridge, ions carry charge and keep the half-cells approximately neutral. Anions migrate towards the zinc side and cations towards the copper side.</p>
    <p>Electrode tables use reduction potentials measured relative to the standard hydrogen electrode, assigned 0 V under standard conditions. E°<sub>cell</sub> = E°<sub>cathode</sub> − E°<sub>anode</sub>, using reduction values for both terms. Balance electrons by multiplying the half-equations when needed. Electrode potential is energy per unit charge and does not scale with equation coefficients.</p>
</section>

<section id="section-2">
    <h2>Nernst equation and reaction quotient</h2>
    <p>The Nernst equation connects cell potential and composition. E = E° − (RT/nF) ln Q. At 298 K, this becomes E = E° − (0.05916 V/n) log<sub>10</sub>Q. Here n is the moles of electrons transferred per mole of balanced reaction and F ≈ 96,485 C/mol. Q is calculated for the reaction as written. Pure solids and liquids have activity 1 and are left out. Dilute concentration ratios approximate the corresponding dissolved activities in textbook problems.</p>
    <p><strong>Worked example.</strong> E°(Cu<sup>2+</sup>/Cu) = +0.34 V and E°(Zn<sup>2+</sup>/Zn) = −0.76 V, giving E° = 1.10 V. For the Daniell reaction, n = 2 and Q ≈ [Zn<sup>2+</sup>]/[Cu<sup>2+</sup>]. At 298 K with [Zn<sup>2+</sup>] = 1.00 M and [Cu<sup>2+</sup>] = 0.0100 M, Q = 100 and E = 1.10 − (0.05916/2) × 2 ≈ 1.04 V. Increasing Q lowered the cell voltage.</p>
</section>

<section id="section-3">
    <h2>Electrical work, Gibbs energy and equilibrium</h2>
    <p>For a reversible cell, ΔG = −nFE and ΔG° = −nFE°. A positive cell potential means ΔG is negative and the written reaction is favoured at that composition and temperature. At equilibrium Q = K, E = 0 and ΔG = 0. Combining the Nernst equation with this equilibrium condition gives ln K = nFE°/(RT) or log<sub>10</sub>K = nE°/0.05916 V at 298 K.</p>
    <p><strong>Worked example.</strong> A two-electron reaction has E° = +0.296 V at 298 K. ΔG° = −2 × 96,485 × 0.296 ≈ −57.1 kJ/mol of reaction as written. Its log<sub>10</sub>K is 2 × 0.296/0.05916 ≈ 10.0, giving K ≈ 1.0 × 10<sup>10</sup>. This predicts an equilibrium lying strongly towards products. It gives no reaction time.</p>
</section>

<section id="section-4">
    <h2>Ionic conductance and Kohlrausch’s law</h2>
    <p>Conductance G = 1/R is measured in siemens (S). The cell constant ℓ/A depends on electrode spacing and area. Conductivity κ = Gℓ/A measures the ability of the solution to conduct across a specified geometry. A cell constant in cm<sup>−1</sup> gives κ in S/cm. For c in mol/L and κ in S/cm, molar conductivity Λ<sub>m</sub> = 1000κ/c has units S·cm²/mol.</p>
    <p><strong>Worked example.</strong> At R = 500 Ω and ℓ/A = 1.25 cm<sup>−1</sup>, κ = (1/500) × 1.25 = 2.50 × 10<sup>−3</sup> S/cm. At c = 0.0200 mol/L, Λ<sub>m</sub> = 125 S·cm²/mol. Dilution generally lowers κ because there are fewer ions per unit volume. It raises Λ<sub>m</sub> because ions move more independently and, for weak electrolytes, the fraction ionised increases.</p>
    <p>Kohlrausch’s law adds the limiting ionic conductivities with their stoichiometric multiplicities. For example, Λ°<sub>m</sub>(CaCl<sub>2</sub>) = λ°(Ca<sup>2+</sup>) + 2λ°(Cl<sup>−</sup>). To get Λ° for ethanoic acid, add Λ°(HCl) and Λ°(sodium ethanoate), then subtract Λ°(NaCl). With values 426.0, 91.0 and 126.4 S·cm²/mol, the result is 390.6 S·cm²/mol. In a simple weak-electrolyte solution, Λ<sub>m</sub>/Λ°<sub>m</sub> estimates the ionised fraction.</p>
</section>

<section id="section-5">
    <h2>Electrolysis, batteries and corrosion</h2>
    <p>Faraday’s laws relate charge passed to chemical change. Charge q = It, and q/F gives moles of electrons. For a pure metal ion requiring z electrons per atom, mass deposited = M<sub>m</sub>It/(zF) at 100% current efficiency, where M<sub>m</sub> is the molar mass. Actual products in an aqueous cell can depend on competing water reactions, concentration and electrode material.</p>
    <p><strong>Paper calculation.</strong> A hypothetical copper-deposition problem passes 1930 C through a system at 100% current efficiency. Since Cu<sup>2+</sup> requires two electrons, 1930/(2 × 96,485) = 0.0100 mol of copper, or 0.635 g.</p>
    <table><thead><tr><th>Example</th><th>What makes it distinct</th></tr></thead><tbody><tr><td>Dry cell</td><td>A primary cell using a paste electrolyte, with zinc oxidised and manganese dioxide participating in the cathode reaction.</td></tr><tr><td>Lead accumulator</td><td>A rechargeable cell. During discharge, both electrodes form PbSO<sub>4</sub> and the sulfuric acid concentration falls.</td></tr><tr><td>Hydrogen–oxygen fuel cell</td><td>Externally supplied reactants produce water and electrical energy while they are fed to the cell.</td></tr><tr><td>Rusting</td><td>Iron is oxidised at microscopic anodic regions while oxygen is reduced in moist cathodic regions. Barrier coatings limit contact with the environment. Zinc coating can also protect iron by oxidising in its place.</td></tr></tbody></table>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>For a cell with a +0.80 V cathode and a −0.44 V anode, both given as standard reduction potentials, find E°.</li><li>At 298 K, a one-electron reaction has E° = 0.50 V and Q = 10. Find E.</li><li>A 0.0500 M electrolyte has κ = 5.00 × 10<sup>−3</sup> S/cm. Find Λ<sub>m</sub>.</li><li>How much silver can be deposited by 965 C in the ideal model? Take Ag<sup>+</sup> + e<sup>−</sup> → Ag and M<sub>m</sub> = 107.9 g/mol.</li><li>What happens to the two half-cells’ electrical neutrality if a salt bridge is disconnected while the circuit is operating?</li></ol>
    <p><strong>Answers.</strong> (1) 0.80 − (−0.44) = +1.24 V. (2) 0.50 − 0.05916 = 0.441 V. (3) 1000 × 0.00500/0.0500 = 100 S·cm²/mol. (4) (965/96,485) × 107.9 ≈ 1.08 g. (5) Charge begins to accumulate in the half-cells. This opposes further net reaction and the current rapidly falls.</p><p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Chemistry_SecP2_2026-27.pdf#page=8">CBSE Chemistry curriculum, 2026–27</a> · <a href="https://www.ncert.nic.in/textbook/pdf/lech102.pdf">NCERT Chemistry Part I, Unit 2</a></p>
</section>

@endverbatim
