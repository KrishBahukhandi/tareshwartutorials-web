@section('outline')
    <ol>
        <li><a href="#section-1">Genes, alleles and variation</a></li>
        <li><a href="#section-2">Work a one-trait cross</a></li>
        <li><a href="#section-3">Track two traits and separate what is inherited</a></li>
        <li><a href="#section-4">Chromosomes and typical sex determination</a></li>
        <li><a href="#section-5">Practice questions and answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Genes, alleles and variation</h2>
    <p>Heredity is the transmission of traits from parents to offspring. A <strong>gene</strong> is a stretch of DNA that influences a characteristic, often through a functional product such as a protein. Alternative forms of a gene are <strong>alleles</strong>. Different alleles can produce differences in how a trait develops.</p>
    <p>A <strong>genotype</strong> describes the alleles an individual carries for the traits under discussion. A <strong>phenotype</strong> is the observable expression. Phenotypes can also depend on the environment. Two plants with similar inherited potential may reach different heights if light or water differs.</p>
    <p>In many examples, a person inherits one allele of an autosomal gene from each biological parent. Gamete formation separates the two copies, and fertilisation pairs copies again. This preserves chromosome number across generations and gives siblings different possible combinations.</p>
</section>

<section id="section-2">
    <h2>Work a one-trait cross</h2>
    <p>Let T stand for a tall pea allele and t for a short allele in a simplified Mendelian example. TT and tt carry two matching alleles, so they are <strong>homozygous</strong>. Tt carries different alleles, so it is <strong>heterozygous</strong>. If T is dominant, Tt is tall.</p>
    <ol><li>Cross TT with tt. Each first-generation offspring receives T and t, giving Tt and a tall phenotype.</li><li>Cross two Tt plants. Each produces gametes carrying T or t.</li><li>List four equally likely combinations: TT, Tt, tT and tt.</li></ol>
    <table><thead><tr><th>Gametes</th><th>T</th><th>t</th></tr></thead><tbody><tr><th>T</th><td>TT</td><td>Tt</td></tr><tr><th>t</th><td>Tt</td><td>tt</td></tr></tbody></table>
    <p>The expected genotype ratio is 1 TT : 2 Tt : 1 tt. The expected phenotype ratio is 3 tall : 1 short. Ratios describe probabilities across many offspring. A cross with four seeds can produce a different observed ratio by chance.</p>
</section>

<section id="section-3">
    <h2>Track two traits and separate what is inherited</h2>
    <p>In a simplified cross between RrYy plants, R represents round seeds and Y represents yellow seeds. If the two genes assort independently, each parent can supply RY, Ry, rY or ry gametes at equal frequencies. Round yellow offspring occur with probability 3/4 × 3/4 = 9/16. Wrinkled green offspring occur with probability 1/4 × 1/4 = 1/16. The full expected phenotype ratio is 9 : 3 : 3 : 1.</p>
    <p>Independent assortment works in this model when the genes behave independently. Features controlled by many genes, genes inherited together and traits with environmental effects can show other patterns. A dominant allele is expressed in a heterozygote. Its frequency in the population depends on additional factors.</p>
    <p>A scar or an increase in muscle size from exercise is an <strong>acquired</strong> change. It does not usually alter the genetic information passed on in gametes. A heritable difference must be transmitted through reproductive cells.</p>
</section>

<section id="section-4">
    <h2>Chromosomes and typical sex determination</h2>
    <p>In the usual human XX/XY model, an egg supplies an X chromosome. A sperm supplies either X or Y. The resulting combination is typically XX or XY. These combinations commonly correspond to female or male development, respectively. Human development also has biological variations beyond this simplified school model.</p>
    <p>Fertilisation determines which sperm contributes and is a chance event. Parents cannot choose the outcome by wishing or acting in a particular way. Other organisms can use different mechanisms, including environmental cues in some reptiles.</p>
    <p class="takeaway"><strong>A quick probability check.</strong> In the simplified model with two equally likely sperm types, the chance of either combination is about one half for each fertilisation. Earlier outcomes do not change the probability for the next fertilisation.</p>
</section>

<section id="section-5">
    <h2>Practice questions and answers</h2>
    <h3>1. What are the expected offspring of Tt × tt?</h3><p>The first parent can supply T or t. The second supplies t. Half the offspring are expected to be Tt and tall, and half tt and short.</p>
    <h3>2. Why can a short plant appear when both parents are tall?</h3><p>Both parents can be heterozygous Tt. Each can pass t to an offspring, producing tt.</p>
    <h3>3. In a cross RrYy × RrYy, what is the probability of being round and green?</h3><p>Round is 3/4 and green is 1/4. With independent assortment, multiply to get 3/16.</p>
    <h3>4. Can a cauliflower plant pass its clipped leaves to its offspring as a genetic trait?</h3><p>No. Clipping leaves does not replace or modify the relevant alleles in the plant’s reproductive cells.</p>
    <h3>5. Why might two plants with the same alleles grow to different heights?</h3><p>Development also depends on the environment. A plant receiving inadequate light, minerals or water may grow less even with the same inherited potential.</p><p class="source"><strong>Further reading</strong> · <a href="https://www.ncert.nic.in/textbook/pdf/jesc108.pdf">NCERT, Science, Chapter 8</a></p>
</section>

@endverbatim
