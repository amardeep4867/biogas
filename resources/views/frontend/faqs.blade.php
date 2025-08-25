@extends('layouts.masters.home')
@section('content')
<section class="bio_Faq_section">
  <div class="container-fluid px-5">
    <div class="row pt-5 pb-5" style="padding-left: 10px; padding-right: 10px;">
      <div class="col-md-12 white_bg_with_border_shaddow " style="padding: 0;overflow: hidden;">
        <button class="tablink" onclick="openPage('Basics', this, 'green')" id="defaultOpen">Basics</button>
        <button class="tablink" onclick="openPage('Benefits', this, '#871127')">Benefits</button>
        <button class="tablink" onclick="openPage('O_M', this, '#137fcd')">O & M</button>
        <button class="tablink" onclick="openPage('Technology', this, '#88a517')">Technology</button>
        <button class="tablink" onclick="openPage('MNRE_Support_Policy_Scheme', this, '#6b0c83')">MNRE Support Policy & Scheme</button>

<div id="Basics" class="tabcontent">
  <h3 class="border_botm1px pb-3 pt-3 hdng_green">Basics</h3>
  <div class="row">
    <div class="col-md-12">
      <div id="accordion" class="Basics_acrdn comn_acrdn_stng">
        <div class="card">
          <div class="card-header">
            <a class="btn" data-bs-toggle="collapse" href="#collapseOne">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What is biogas?
            </a>
          </div>
          <div id="collapseOne" class="collapse show" data-bs-parent="#accordion">
            <div class="card-body">
              <p>It is a process of Biological decomposition of organic materials like cowdung, poultry droppings etc. in the absence of oxygen. It is also called as anaerobic digestion. </p>
               
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapseTwo"> 
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  What is composition of Biogas? 
          </a>
          </div>
          <div id="collapseTwo" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
              <p>Methane (CH<sub>4</sub>) 55-60%, Carbon dioxide (CO<sub>2</sub>) 35-40%, Trace elements of Ammonia Hydrogen Sulphide (H2S) and moisture. </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapseThree">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  What is the Calorific value of Biogas? 
            </a>
          </div>
          <div id="collapseThree" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>4500-5000 K.Cal/m<sup>3</sup></p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapsefour">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What are the uses of Biogas? 
            </a>
          </div>
          <div id="collapsefour" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>Biogas Can be used for cooking, Lighting and running of engines. </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapsefive">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What is the equivalent value of 1m3 as compared to LPG?  
            </a>
          </div>
          <div id="collapsefive" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>0.42 kg of LPG </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse6">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What are the merits of Biogas?   
            </a>
          </div>
          <div id="collapse6" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>If helps in rural sanitation, eliminate drudgery of women, reducing, deforestation, provides good quality 
                organic manure and providing convenient safe and aesthetic waste disposal method </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse7">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Biogas plant can be connected to Latrine?    
            </a>
          </div>
          <div id="collapse7" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>Yes, gives more methane    </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse8">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What is the optimum pH for biogas production?    
            </a>
          </div>
          <div id="collapse8" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>6.5 to 7.5 pm    </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse9">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What is the optimum   Solid Concentration  for biogas production ?  
            </a>
          </div>
          <div id="collapse9" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>10-12%    </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse10">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What is the optimum  C:N for biogas production? 
            </a>
          </div>
          <div id="collapse10" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>30:1    </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse11">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What is the optimum  Temperature for biogas production? 
            </a>
          </div>
          <div id="collapse11" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>35-40<sup>0</sup>C    </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse12">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Biogas produced m3 per kg of cowdung is? 
            </a>
          </div>
          <div id="collapse12" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>0.04m<sup>3</sup>   </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse13">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Biogas produced m3 per kg of poultry droppings? 
            </a>
          </div>
          <div id="collapse13" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>0.07m<sup>3</sup>   </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse14">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Biogas produced m3 per kg of Horse dung? 
            </a>
          </div>
          <div id="collapse14" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>0.04m<sup>3</sup>   </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse15">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Biogas produced m 3 per kg of sheap /goat? 
            </a>
          </div>
          <div id="collapse15" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>0.06m<sup>3</sup>   </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse16">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Biogas produced m3 per kg of Piggery? 
            </a>
          </div>
          <div id="collapse16" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>0.07m<sup>3</sup>   </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse17">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Biogas produced m3 per kg of Human Excreta? 
            </a>
          </div>
          <div id="collapse17" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>0.08 m3<sup>3</sup>   </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse18">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What is the  Hydraulic retention time for Tropical region is ? 
            </a>
          </div>
          <div id="collapse18" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>30 days  </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse19">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What is the  Hydraulic retention time for  Sub tropical region  ? 
            </a>
          </div>
          <div id="collapse19" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>40 days  </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse20">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What type of wastes produces Biogas? 
            </a>
          </div>
          <div id="collapse20" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>Any organic waste has the potential to produce biogas: human excreta, manure, animal slurry, fruit and vegetable waste, slaughterhouse waste, meat packing waste, dairy waste, brewery and distillery waste.  </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse21">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Can biogas be used in place of fossil fuels? How? 
            </a>
          </div>
          <div id="collapse21" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>Methane is the principal gas in biogas.  Methane is also the main component in natural gas, a fossil fuel. Biogas can 
                be used to replace natural gas in many 
                applications including: cooking, heating, steam and power generation, vehicular fuel, and as a pipeline gas.</p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse22">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What are the environmental impacts of producing/using biogas? 
            </a>
          </div>
          <div id="collapse22" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>Biogas production can reduce the pollution potential in wastewater by converting oxygen demanding organic matter that could cause low oxygen levels in surface waters.  Nutrients, like nitrogen and
                 phosphorous are conserved in biogas effluents and can be used to displace chemical fertilizers in crop production.  </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse23">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Does biogas contribute to climate change? 
            </a>
          </div>
          <div id="collapse23" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>While combustion of biogas, like natural gas, produces carbon dioxide (CO<sub>2</sub>), a greenhouse gas, the carbon in biogas comes from plant matter 
                that fixed this carbon from atmospheric CO<sub>2</sub>.  Thus, biogas production is carbon-neutral and does not add to greenhouse gas emissions.  
                Further, any consumption of fossil fuels replaced by biogas will lower CO<sub>2</sub> emissions.    </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse24">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> How much energy is contained in biogas?
            </a>
          </div>
          <div id="collapse24" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>One m<sup>2</sup> of biogas contains an equivalent of 6 kWh of thermal energy. However, when converting biogas into electrical power, 
                about 2 kWh of electricity is generated, the rest is converted into heat energy. Eg. 2 kWh is enough to power 100 
                watts of lamp for 20 hours.   </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse25">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What does the capacity of biogas plant mean?
            </a>
          </div>
          <div id="collapse25" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>The capacity of the biogas plant indicates how much biogas the plant produces in one day. For eg. 
                1 m<sup>3</sup> biogas plant produces 1000 litres or 1 m<sup>3</sup> (1 m<sup>3</sup> = 1000 litres) of biogas in one day. </p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse26">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Is it possible for an ordinary mason to construct these biogas plants?
            </a>
          </div>
          <div id="collapse26" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>No. Only trained masons can construct these biogas plants, as it requires more skill to complete the construction without any cracks.</p>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <a class="collapsed btn" data-bs-toggle="collapse" href="#collapse27">
              <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What are the responsibilities that a beneficiary should take to build good biogas plant?
            </a>
          </div>
          <div id="collapse27" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">
               <p>The necessary documents and complete information about the operation of the plant should be obtained from the construction agency, for 
                subsidy of the construction work, the information about the initial filling of the plant, the availability of the operating material and any 
                other related information. The phone number of the concerned department / agency employee should be obtained and noted.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="Benefits" class="tabcontent">
  <h3 class="border_botm1px pb-3 pt-3 hdng_red">Benefits</h3>
  <div id="accordion2" class="Benefits_acrdn comn_acrdn_stng">
    <div class="card">
      <div class="card-header">
        <a class="btn" data-bs-toggle="collapse" href="#Benefits_acrdn1">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> What happens to raw materials after biogas production?
        </a>
      </div>
      <div id="Benefits_acrdn1" class="collapse show" data-bs-parent="#accordion2">
        <div class="card-body">
          <p>Despite the common opinion that the amount of input raw material to fermentation corresponds to the volume of raw material after it, 
            the quality of the raw material improves (virtually no odour, improved fertilizer properties, reduced organic loading and degree of contamination). 
            The raw material can be divided into solid and liquid fractions, 
            it can also be used as organic bio fertilizer for fields.</p>
            <p><strong>How much Biogas usage can help in replacing other fuel / energy source towards protecting environment? </strong></p>
            <p>1 m<sup>3</sup>  raw bio-gas usage is equal /replace the following Equivalent quantities of other source </p>
            <p>
              <table class="table table-bordered" style="background-color: #ffffff;">
                <thead>
                  <tr>
                    <th style="width:50%">Name of the fuel</th>
                    <th style="width:50%">Quantity </th>
                    
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>Kerosene</strong></td>
                    <td>0.620 Ltr</td>
                    
                  </tr>
                  <tr>
                    <td><strong>Fire-wood</strong></td>
                    <td>3.474 kg</td>
                    
                  </tr>
                  <tr>
                    <td><strong>Cow dung cakes</strong></td>
                    <td>12.296 kg</td>
                    
                  </tr>
                  <tr>
                    <td><strong>Charcoal</strong> </td>
                    <td>1.458 kg</td>
                    
                  </tr>
                  <tr>
                    <td><strong>Soft coke</strong></td>
                    <td>1.605 kg</td>
                    
                  </tr>
                  <tr>
                    <td><strong>Butane</strong></td>
                    <td>0.433 kg</td>
                    
                  </tr>
                  <tr>
                    <td><strong>Furnace oil</strong></td>
                    <td>0.4171 Ltr </td>
                    
                  </tr>
                </tbody>
              </table>
            </p>
        </div>
      </div>
    </div>
   
    
  </div> 
</div>

<div id="O_M" class="tabcontent">
  <h3 class="border_botm1px pb-3 pt-3 hdng_blue">O_&_M</h3>
  <div id="accordion3" class="o_m_acrdn comn_acrdn_stng">
    <div class="card">
      <div class="card-header">
        <a class="btn" data-bs-toggle="collapse" href="#o_m_acrdn1">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> How difficult is it to run a biogas plant?
        </a>
      </div>
      <div id="o_m_acrdn1" class="collapse show" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>A biogas plant is like an animal. You must feed it every day and feed it with appropriate feedstock in the adequate amount. 
            Just like an animal if you don’t take good care of it, it will become ill and will yield poor results.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn2"> 
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  What are the optimum conditions for the biogas plant to operate?
      </a>
      </div>
      <div id="o_m_acrdn2" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
           <p>The temperature should be in the range of 35 to 38 °C with the input slurry pH of 6.5 to 7.5. In the low temperature regions 
            either hot water can be added to the input slurry or the digester can be insulated with a hot water jacket.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn3">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  How waste should be fed to the biogas plant?
        </a>
      </div>
      <div id="o_m_acrdn3" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>The feedstock should be mixed with water in the ratio of 1:1, made into slurry form and then can be fed to 
            biogas plant. It majorly depends on the total solids content of waste materials. The optimum total solids content 
            of the waste material should be 8-10% for the better activity of microorganisms. </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn4">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Whether biogas can be directly used in engines?
        </a>
      </div>
      <div id="o_m_acrdn4" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>No. The biogas has to be purified by removing the Carbon dioxide and Hydrogen Sulphide using scrubbing 
            process and then it can be used in engines.  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn5">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Is it safe to use biogas in kitchen?
        </a>
      </div>
      <div id="o_m_acrdn5" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Yes. The density of biogas is lesser than the density of air. Hence, the chance of fire accident is very much lower compared to LPG.  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn6">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Can biogas be used in the LPG cooking stoves?
        </a>
      </div>
      <div id="o_m_acrdn6" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>No. There are stoves that are specifically designed for using biogas (The diameter of the burner holes is larger than LPG stoves).  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn7">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Is there any waste treatment to be followed for slurry disposal?
        </a>
      </div>
      <div id="o_m_acrdn7" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>The slurry need not be treated and can be directly disposed off to the agricultural field or shade dried and made into pellets for storage purposes.  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn8">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  How to identify the leakage of biogas from the plant?
        </a>
      </div>
      <div id="o_m_acrdn8" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>A solution of soap is made and applied over the dome. In case of cracks in the dome, there will be formation of bubbles indicating the leakage of biogas.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn9">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  I have a running plant, I need one more plant. Our plant was built 8 to10 years ago 
          but it is not functional, can we get another one? We are two brothers living in the same house right now; house and land are in the name of father. 
           Can we build individual plant on our account/name? Due to lack of real answers to the above questions at the departmental level, 
           many plants are not able to be built. What should we do?
        </a>
      </div>
      <div id="o_m_acrdn9" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>It is true that once a beneficiary runs a plant, and later on he feels shortage of fuel. For this, a 
            suitable decision can be taken by giving the detailed explanation in written by the beneficiary in the construction department with all the information.
             At present there are no clear guidelines in this matter in the central government rules.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn10">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  How many days the running plant can be leave without daily feeding?
        </a>
      </div>
      <div id="o_m_acrdn10" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Under special circumstances, the running plant can be kept for 30 to 40 days without feeding but its gate valve should be well closed.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn11">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Plants initially gives good gas, after some time it goes low, how do  we keep it under control?
        </a>
      </div>
      <div id="o_m_acrdn11" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Deenbandhu is better for long run use but water should not be more in the slurry. Complete slurry movement in the large tank should be done regularly. 
            The amount of Daily feeding should be controlled rather than uniform feeding. Pipe Joints, gate volve, connection of stove should always be checked.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn12">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  How much quantity of cowdung and water can be put for 1m<sup>3</sup> biogas plant?
        </a>
      </div>
      <div id="o_m_acrdn12" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>25 kg cowdung and 25 ltr of water </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn13">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  How much quantity of cowdung and water can be put for 2m<sup>3</sup> biogas plant? 
        </a>
      </div>
      <div id="o_m_acrdn13" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>50kg cowdung and 50 ltr of water  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn14">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  How much quantity of cowdung and water can be put for 3m<sup>3</sup> biogas plant?  
        </a>
      </div>
      <div id="o_m_acrdn14" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>75 kg cowdung and 75 ltr of water   </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn15">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  How much quantity of cowdung and water can be put for 4m<sup>3</sup> biogas plant?   
        </a>
      </div>
      <div id="o_m_acrdn15" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>100 kg cowdung and 100 ltr of water    </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn16">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  What is the proportionate of mixing cowdung and water for biogas plant?    
        </a>
      </div>
      <div id="o_m_acrdn16" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>1:1    </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn17">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  What are the popular models of biogas plant?     
        </a>
      </div>
      <div id="o_m_acrdn17" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Deenabandhu and KVIC </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn18">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Flames are long?     
        </a>
      </div>
      <div id="o_m_acrdn18" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Adjust the air shutter </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn19">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Flames are not steady and reddish instead of blue?     
        </a>
      </div>
      <div id="o_m_acrdn19" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Remove collected water in pipelines  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn20">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Slurry not passing through inlet pipe?     
        </a>
      </div>
      <div id="o_m_acrdn20" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Chocking in inlet pipe and insert bamboo stick inside the inlet pipe, move it up and down.  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn21">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  First collection of biogas does not burn?      
        </a>
      </div>
      <div id="o_m_acrdn21" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>more air or CO<sub>2</sub> in the first collection of gas and allow the gas to escape 3-4 times.    </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn22">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Gas exhausts very quickly after opening of main gas valve?     
        </a>
      </div>
      <div id="o_m_acrdn22" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Gas tap filled to burner is open and may be leakage in pipeline  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn23">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Generation of biogas is very slow?      
        </a>
      </div>
      <div id="o_m_acrdn23" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Due to low temperature and pH, gas generation is low. Put slurry during afternoon, add poultry waste and adjust pH by adding line water   </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn24">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Poor illumination of lamp?     
        </a>
      </div>
      <div id="o_m_acrdn24" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Low gas pressure and obstruction, between gas regulator and ventury.   </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn25">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Digester of floating drum model over flows?     
        </a>
      </div>
      <div id="o_m_acrdn25" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Chocking of outlet and remove the blocking using bamboo.  </p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#o_m_acrdn26">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Other animal waste /excreta can be used for biogas?     
        </a>
      </div>
      <div id="o_m_acrdn26" class="collapse" data-bs-parent="#accordion3">
        <div class="card-body">
          <p>Yes, we can supplement other animal wastes like poultry waste, goat & sheep and piggery waste to enhance the biogas production.  </p>
        </div>
      </div>
    </div>

  </div>
</div>

<div id="Technology" class="tabcontent">
  <h3 class="border_botm1px pb-3 pt-3 hdng_orange">Technology</h3>
  <div id="accordion4" class="technology_acrdn comn_acrdn_stng">
    <div class="card">
      <div class="card-header">
        <a class="btn" data-bs-toggle="collapse" href="#technology_acrdn1">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> How long does it take to build a biogas plant?
        </a>
      </div>
      <div id="technology_acrdn1" class="collapse show" data-bs-parent="#accordion4">
        <div class="card-body">
          <p>Small size biogas plants (1 - 25 m<sup>3</sup>) can be constructed and made functional within a duration of 1-2 months. Large capacity 
            (>25 m<sup>3</sup>) may take about 4-6 months to have a functional biogas plant.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#technology_acrdn2"> 
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Are there any chances of transmitting pathogens through using the digested slurry from the biogas plant?
      </a>
      </div>
      <div id="technology_acrdn2" class="collapse" data-bs-parent="#accordion4">
        <div class="card-body">
          <p>No. As the biogas plant functions at a temperature of 35 - 40 °C under anaerobic condition, any bacteria or virus present in it will be denatured. Also, this causes the 
            weed seeds to be dormant and prohibit the weed growth when applied to the agricultural field.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#technology_acrdn3">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Which plants are more successful in terms of utility?
        </a>
      </div>
      <div id="technology_acrdn3" class="collapse" data-bs-parent="#accordion4">
        <div class="card-body">
          <p>In view of utility Deenbandhu and KVIC models are more successful plant.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#technology_acrdn4">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Deenbandhu plant gives good gas initially, why should it decrease after some time?
        </a>
      </div>
      <div id="technology_acrdn4" class="collapse" data-bs-parent="#accordion4">
        <div class="card-body">
          <p>This problem is mainly due to three reasons in Deenbandhu plant first due to change in quantity and quality of 
            Daily feeding, the pipe joints open it selves and on repeatedly closing the gate valve.</p>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="MNRE_Support_Policy_Scheme" class="tabcontent">
  <h3 class="border_botm1px pb-3 pt-3 hdng_purple">MNRE_Support_Policy_&_Scheme</h3>
  <div id="accordion5" class="suprt_polcy_acrdn comn_acrdn_stng">
    <div class="card">
      <div class="card-header">
        <a class="btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn1">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> How beneficial is the family type biogas plant per family, financially?
        </a>
      </div>
      <div id="suprt_polcy_acrdn1" class="collapse show" data-bs-parent="#accordion5">
        <div class="card-body">
        <p>Usually, it takes one hour for a person to pour cow dung solution daily in a family biogas plant. Whereas in turn, the maximum usage of gas 
          is 0.31 cubic meter per person per day with a LPG equivalent value of Rs.7.50 for 0.2 kg and the equivalent 
          value of NPK in biogas fertilizer from dung is Rs. 5.00, thus approximately Rs 12.5 is daily savings per person per day.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn2"> 
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Do any of the authorized banks provide financial assistance in the form of a 
          compulsory loan for the construction of the plant or does the construction agency help in getting loan from the bank?
      </a>
      </div>
      <div id="suprt_polcy_acrdn2" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>No, at present most of the banks do not provide separate loan for construction of family biogas plant. There are no clear guidelines by the authorized 
            banks. The manufacturing agency also does not cooperate in getting plant construction loan from the bank, although this decision is within the
             jurisdiction of the bank. Therefore, 
            the farmer can get the plant constructed by taking a general loan or agricultural loan.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn3">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Currently how does the central government calculate the subsidy on the plant?
        </a>
      </div>
      <div id="suprt_polcy_acrdn3" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>According to the central government guidelines, a plant with a capacity of 2 cubic meters is required to meet the fuel requirement of a 5 member's family. 
            Considering this the basis actual value is calculated to 
            provide 45% to 50 % for providing subsidy. At the meantime, many state governments are also provides different assistance.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn4">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Whether beneficiary should get grant according to capacity
           on construction of family type biogas plant?
        </a>
      </div>
      <div id="suprt_polcy_acrdn4" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>Capacity wise decision on biogas plant subsidy can be taken jointly by the central and the state government.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn5">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Does the central government revise the grant amount every year
          with the value of inflation rate?
        </a>
      </div>
      <div id="suprt_polcy_acrdn5" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>No, yet the central government amends the grant amount in 5 years or more.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn6">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  What is the reason, why biogas plant is relatively less built or not and what measures should be taken for this?
        </a>
      </div>
      <div id="suprt_polcy_acrdn6" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>Although it depends on the wishes of the farmer, mainly the farmer needs lump sum financial assistance at the time of construction while the grant 
            money also gets after the construction because the middle and small farmers are not so financially capable while 
            Other means of the fuel become available at monthly expense, compared to being able to construct it, at a reasonable cost.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn7">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  After knowing the benefits of biogas plant at the village level,
           due to less publicity, why most of the farmers are still not fully aware of its construction and operation?
        </a>
      </div>
      <div id="suprt_polcy_acrdn7" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>Through the limited resources of the agency working in the state government, this program has been going on for the past many years, so 
            basically the farmers have some information. Currently 
            many self-employed workers are also working in this area. Information through new telecommunications also can be obtained.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn8">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  What is the expected action if many plants remain non-functional due 
          to construction shortcomings or lack of proper selection of beneficiaries?
        </a>
      </div>
      <div id="suprt_polcy_acrdn8" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>It depends on the construction agency and the beneficiary, but according to the central government's plan, the plant is built by 
            the construction agency in a guarantee of 5 years, in which case the beneficiary should get the construction faults 
            with the help of the construction agency.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn9">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Does after conducting a survey at the village or panchayat level by the central government 
          before gives an annual target to the village for producing biogas plant?
        </a>
      </div>
      <div id="suprt_polcy_acrdn9" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>No, their targets are set based on the demand of construction agencies working in the districts of the state.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn10">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Can the project be run smoothly by the construction agency through the sarpanch and secretary of the gram panchayat?
        </a>
      </div>
      <div id="suprt_polcy_acrdn10" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>There is scope for this because the number of employees in the construction agency is limited, so it can be run well through the sarpanch and village secretary of the gram panchayat as they are regular in contact with villagers.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn11">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Are there any technical institutions of the State Government 
          in the states that continuously monitor the work of the working agencies?
        </a>
      </div>
      <div id="suprt_polcy_acrdn11" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>No, most of the state government has no technical institution.</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <a class="collapsed btn" data-bs-toggle="collapse" href="#suprt_polcy_acrdn12">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Does the agencies working in states are under central government?
        </a>
      </div>
      <div id="suprt_polcy_acrdn12" class="collapse" data-bs-parent="#accordion5">
        <div class="card-body">
          <p>No, it is appointed by the state government.</p>
        </div>
      </div>
    </div>
  </div>
</div>
      
      </div>
    </div>
</div>

</section>


   

        


@endsection
@section('scripts')
<script>
// $(function() {
//     if (screen.width > 1366) $('.faq-box').css('max-height', '500px');
// })
</script>
@endsection