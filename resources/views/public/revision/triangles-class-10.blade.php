@section('outline')
    <ol>
        <li><a href="#section-1">Similarity and order</a></li>
        <li><a href="#section-2">Basic Proportionality Theorem</a></li>
        <li><a href="#section-3">Criteria for similar triangles</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Similarity and order</h2>
    <p>Similar triangles have equal corresponding angles and proportional corresponding sides. Congruent triangles are similar with scale factor 1. Equilateral triangles of sides 4 cm and 9 cm are similar with scale factor 9/4, but their sizes differ.</p><p>In △ABC ∼ △PQR, the order says A ↔ P, B ↔ Q, C ↔ R. Consequently AB/PQ = BC/QR = CA/RP. Use matching positions to avoid pairing the wrong sides.</p>
</section>

<section id="section-2">
    <h2>Basic Proportionality Theorem</h2>
    <p>Let D lie on AB and E lie on AC in △ABC. If DE ∥ BC, then AD/DB = AE/EC. Write [XYZ] for the area of triangle XYZ. Triangles ADE and BDE have bases AD and DB along the same line and share the altitude from E, so [ADE]/[BDE] = AD/DB. Similarly [ADE]/[CDE] = AE/EC. Triangles BDE and CDE have the same base DE and equal heights because B and C lie on the line through BC parallel to DE. Thus [BDE] = [CDE] and the two ratios are equal.</p><p><strong>Converse.</strong> If D and E divide their sides in the same ratio, DE ∥ BC. For example, AD = 6, DB = 9, and AE = 8 imply EC = 12 when DE ∥ BC. Conversely, those four lengths are enough to show the parallelism.</p>
</section>

<section id="section-3">
    <h2>Criteria for similar triangles</h2>
    <table><thead><tr><th>Criterion</th><th>What to show</th></tr></thead><tbody><tr><td>AA</td><td>Two pairs of equal corresponding angles. The third pair then matches.</td></tr><tr><td>SSS</td><td>All three corresponding side ratios match.</td></tr><tr><td>SAS</td><td>Two side ratios match and the angle between those sides is equal.</td></tr></tbody></table><p><strong>Worked example.</strong> The triangles with sides 6, 9, 12 and 10, 15, 20 are similar by SSS since the corresponding ratios are all 3/5. In contrast, side triples 6, 9, 12 and 10, 15, 19 have two matching ratios but fail SSS. Without equal included angles, two side ratios alone cannot establish SAS similarity.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <ol><li>In △ABC, D is on AB and E on AC. AD = 4, DB = 6, AC = 15 and DE ∥ BC. Find AE and EC.</li><li>△XYZ ∼ △PQR with XY = 8, PQ = 12 and QR = 18. Find YZ.</li><li>Two vertical objects on level ground cast shadows at the same instant. A 2 m post casts a 3 m shadow and a tree casts a 12 m shadow. Find the tree’s height.</li></ol><p><strong>Answers.</strong> (1) AD/AB = 4/10 = AE/15, so AE = 6 and EC = 9. (2) YZ/QR = 8/12, so YZ = 12. (3) The right triangles are similar by AA because they share the angle of the sunlight to the horizontal. Height / 12 = 2/3, giving 8 m.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
