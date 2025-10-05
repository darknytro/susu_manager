<!-- page content -->
<div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Add Grantee Partner</h3>
                
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>New Partner <small>Enter details of Partner</small></h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br />
                    <form id="demo-form2" action="<?=base_url('programs/saveGrantee')?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fname">Project Name: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <select id="biz_name" name="biz_name" required="required" class="form-control col-md-7 col-xs-12">
                            <option value="">Select Project</option>
                            <?php 
                              $projects = $this->db->get('projects')->result();
                              foreach($projects as $proj){
                                echo '<option value="'.$proj->id.'">'.$proj->proj_name.'</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fname">Partner Name: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_name" placeholder="Enter business name" name="biz_name" required="required" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="mname">Physical Address: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_address" placeholder="Enter physical address" name="biz_address" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Postal Address: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="postal_address" placeholder="Enter postal address" name="postal_address" required="required" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Partner Email: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_email" placeholder="Enter business email" name="biz_email" required="required" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Partner Contact: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_cnum" placeholder="Enter contact number" name="biz_cnum" required="required" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Contact Person: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_cont_person" placeholder="Enter contact person" name="biz_cont_person" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Position: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="cont_person_position" placeholder="Enter contact person position" name="cont_person_position" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Contact Person Phone: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="cont_person_cnum" placeholder="Enter contact person number" name="cont_person_cnum" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Contact Person Email: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="email" id="cont_person_email" placeholder="Enter contact person email" name="cont_person_email" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nationality">Country: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <select id="nationality" name="nationality" class="form-control col-md-7 col-xs-12">
                               <option value="">Select Country</option>
                               <option value="Afganistan">Afghanistan</option>
                               <option value="Albania">Albania</option>
                               <option value="Algeria">Algeria</option>
                               <option value="American Samoa">American Samoa</option>
                               <option value="Andorra">Andorra</option>
                               <option value="Angola">Angola</option>
                               <option value="Anguilla">Anguilla</option>
                               <option value="Antigua & Barbuda">Antigua & Barbuda</option>
                               <option value="Argentina">Argentina</option>
                               <option value="Armenia">Armenia</option>
                               <option value="Aruba">Aruba</option>
                               <option value="Australia">Australia</option>
                               <option value="Austria">Austria</option>
                               <option value="Azerbaijan">Azerbaijan</option>
                               <option value="Bahamas">Bahamas</option>
                               <option value="Bahrain">Bahrain</option>
                               <option value="Bangladesh">Bangladesh</option>
                               <option value="Barbados">Barbados</option>
                               <option value="Belarus">Belarus</option>
                               <option value="Belgium">Belgium</option>
                               <option value="Belize">Belize</option>
                               <option value="Benin">Benin</option>
                               <option value="Bermuda">Bermuda</option>
                               <option value="Bhutan">Bhutan</option>
                               <option value="Bolivia">Bolivia</option>
                               <option value="Bonaire">Bonaire</option>
                               <option value="Bosnia & Herzegovina">Bosnia & Herzegovina</option>
                               <option value="Botswana">Botswana</option>
                               <option value="Brazil">Brazil</option>
                               <option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
                               <option value="Brunei">Brunei</option>
                               <option value="Bulgaria">Bulgaria</option>
                               <option value="Burkina Faso">Burkina Faso</option>
                               <option value="Burundi">Burundi</option>
                               <option value="Cambodia">Cambodia</option>
                               <option value="Cameroon">Cameroon</option>
                               <option value="Canada">Canada</option>
                               <option value="Canary Islands">Canary Islands</option>
                               <option value="Cape Verde">Cape Verde</option>
                               <option value="Cayman Islands">Cayman Islands</option>
                               <option value="Central African Republic">Central African Republic</option>
                               <option value="Chad">Chad</option>
                               <option value="Channel Islands">Channel Islands</option>
                               <option value="Chile">Chile</option>
                               <option value="China">China</option>
                               <option value="Christmas Island">Christmas Island</option>
                               <option value="Cocos Island">Cocos Island</option>
                               <option value="Colombia">Colombia</option>
                               <option value="Comoros">Comoros</option>
                               <option value="Congo">Congo</option>
                               <option value="Cook Islands">Cook Islands</option>
                               <option value="Costa Rica">Costa Rica</option>
                               <option value="Cote DIvoire">Cote DIvoire</option>
                               <option value="Croatia">Croatia</option>
                               <option value="Cuba">Cuba</option>
                               <option value="Curaco">Curacao</option>
                               <option value="Cyprus">Cyprus</option>
                               <option value="Czech Republic">Czech Republic</option>
                               <option value="Denmark">Denmark</option>
                               <option value="Djibouti">Djibouti</option>
                               <option value="Dominica">Dominica</option>
                               <option value="Dominican Republic">Dominican Republic</option>
                               <option value="East Timor">East Timor</option>
                               <option value="Ecuador">Ecuador</option>
                               <option value="Egypt">Egypt</option>
                               <option value="El Salvador">El Salvador</option>
                               <option value="Equatorial Guinea">Equatorial Guinea</option>
                               <option value="Eritrea">Eritrea</option>
                               <option value="Estonia">Estonia</option>
                               <option value="Ethiopia">Ethiopia</option>
                               <option value="Falkland Islands">Falkland Islands</option>
                               <option value="Faroe Islands">Faroe Islands</option>
                               <option value="Fiji">Fiji</option>
                               <option value="Finland">Finland</option>
                               <option value="France">France</option>
                               <option value="French Guiana">French Guiana</option>
                               <option value="French Polynesia">French Polynesia</option>
                               <option value="French Southern Ter">French Southern Ter</option>
                               <option value="Gabon">Gabon</option>
                               <option value="Gambia">Gambia</option>
                               <option value="Georgia">Georgia</option>
                               <option value="Germany">Germany</option>
                               <option value="Ghana">Ghana</option>
                               <option value="Gibraltar">Gibraltar</option>
                               <option value="Great Britain">Great Britain</option>
                               <option value="Greece">Greece</option>
                               <option value="Greenland">Greenland</option>
                               <option value="Grenada">Grenada</option>
                               <option value="Guadeloupe">Guadeloupe</option>
                               <option value="Guam">Guam</option>
                               <option value="Guatemala">Guatemala</option>
                               <option value="Guinea">Guinea</option>
                               <option value="Guyana">Guyana</option>
                               <option value="Haiti">Haiti</option>
                               <option value="Hawaii">Hawaii</option>
                               <option value="Honduras">Honduras</option>
                               <option value="Hong Kong">Hong Kong</option>
                               <option value="Hungary">Hungary</option>
                               <option value="Iceland">Iceland</option>
                               <option value="Indonesia">Indonesia</option>
                               <option value="India">India</option>
                               <option value="Iran">Iran</option>
                               <option value="Iraq">Iraq</option>
                               <option value="Ireland">Ireland</option>
                               <option value="Isle of Man">Isle of Man</option>
                               <option value="Israel">Israel</option>
                               <option value="Italy">Italy</option>
                               <option value="Jamaica">Jamaica</option>
                               <option value="Japan">Japan</option>
                               <option value="Jordan">Jordan</option>
                               <option value="Kazakhstan">Kazakhstan</option>
                               <option value="Kenya">Kenya</option>
                               <option value="Kiribati">Kiribati</option>
                               <option value="Korea North">Korea North</option>
                               <option value="Korea Sout">Korea South</option>
                               <option value="Kuwait">Kuwait</option>
                               <option value="Kyrgyzstan">Kyrgyzstan</option>
                               <option value="Laos">Laos</option>
                               <option value="Latvia">Latvia</option>
                               <option value="Lebanon">Lebanon</option>
                               <option value="Lesotho">Lesotho</option>
                               <option value="Liberia">Liberia</option>
                               <option value="Libya">Libya</option>
                               <option value="Liechtenstein">Liechtenstein</option>
                               <option value="Lithuania">Lithuania</option>
                               <option value="Luxembourg">Luxembourg</option>
                               <option value="Macau">Macau</option>
                               <option value="Macedonia">Macedonia</option>
                               <option value="Madagascar">Madagascar</option>
                               <option value="Malaysia">Malaysia</option>
                               <option value="Malawi">Malawi</option>
                               <option value="Maldives">Maldives</option>
                               <option value="Mali">Mali</option>
                               <option value="Malta">Malta</option>
                               <option value="Marshall Islands">Marshall Islands</option>
                               <option value="Martinique">Martinique</option>
                               <option value="Mauritania">Mauritania</option>
                               <option value="Mauritius">Mauritius</option>
                               <option value="Mayotte">Mayotte</option>
                               <option value="Mexico">Mexico</option>
                               <option value="Midway Islands">Midway Islands</option>
                               <option value="Moldova">Moldova</option>
                               <option value="Monaco">Monaco</option>
                               <option value="Mongolia">Mongolia</option>
                               <option value="Montserrat">Montserrat</option>
                               <option value="Morocco">Morocco</option>
                               <option value="Mozambique">Mozambique</option>
                               <option value="Myanmar">Myanmar</option>
                               <option value="Nambia">Nambia</option>
                               <option value="Nauru">Nauru</option>
                               <option value="Nepal">Nepal</option>
                               <option value="Netherland Antilles">Netherland Antilles</option>
                               <option value="Netherlands">Netherlands (Holland, Europe)</option>
                               <option value="Nevis">Nevis</option>
                               <option value="New Caledonia">New Caledonia</option>
                               <option value="New Zealand">New Zealand</option>
                               <option value="Nicaragua">Nicaragua</option>
                               <option value="Niger">Niger</option>
                               <option value="Nigeria">Nigeria</option>
                               <option value="Niue">Niue</option>
                               <option value="Norfolk Island">Norfolk Island</option>
                               <option value="Norway">Norway</option>
                               <option value="Oman">Oman</option>
                               <option value="Pakistan">Pakistan</option>
                               <option value="Palau Island">Palau Island</option>
                               <option value="Palestine">Palestine</option>
                               <option value="Panama">Panama</option>
                               <option value="Papua New Guinea">Papua New Guinea</option>
                               <option value="Paraguay">Paraguay</option>
                               <option value="Peru">Peru</option>
                               <option value="Phillipines">Philippines</option>
                               <option value="Pitcairn Island">Pitcairn Island</option>
                               <option value="Poland">Poland</option>
                               <option value="Portugal">Portugal</option>
                               <option value="Puerto Rico">Puerto Rico</option>
                               <option value="Qatar">Qatar</option>
                               <option value="Republic of Montenegro">Republic of Montenegro</option>
                               <option value="Republic of Serbia">Republic of Serbia</option>
                               <option value="Reunion">Reunion</option>
                               <option value="Romania">Romania</option>
                               <option value="Russia">Russia</option>
                               <option value="Rwanda">Rwanda</option>
                               <option value="St Barthelemy">St Barthelemy</option>
                               <option value="St Eustatius">St Eustatius</option>
                               <option value="St Helena">St Helena</option>
                               <option value="St Kitts-Nevis">St Kitts-Nevis</option>
                               <option value="St Lucia">St Lucia</option>
                               <option value="St Maarten">St Maarten</option>
                               <option value="St Pierre & Miquelon">St Pierre & Miquelon</option>
                               <option value="St Vincent & Grenadines">St Vincent & Grenadines</option>
                               <option value="Saipan">Saipan</option>
                               <option value="Samoa">Samoa</option>
                               <option value="Samoa American">Samoa American</option>
                               <option value="San Marino">San Marino</option>
                               <option value="Sao Tome & Principe">Sao Tome & Principe</option>
                               <option value="Saudi Arabia">Saudi Arabia</option>
                               <option value="Senegal">Senegal</option>
                               <option value="Seychelles">Seychelles</option>
                               <option value="Sierra Leone">Sierra Leone</option>
                               <option value="Singapore">Singapore</option>
                               <option value="Slovakia">Slovakia</option>
                               <option value="Slovenia">Slovenia</option>
                               <option value="Solomon Islands">Solomon Islands</option>
                               <option value="Somalia">Somalia</option>
                               <option value="South Africa">South Africa</option>
                               <option value="Spain">Spain</option>
                               <option value="Sri Lanka">Sri Lanka</option>
                               <option value="Sudan">Sudan</option>
                               <option value="Suriname">Suriname</option>
                               <option value="Swaziland">Swaziland</option>
                               <option value="Sweden">Sweden</option>
                               <option value="Switzerland">Switzerland</option>
                               <option value="Syria">Syria</option>
                               <option value="Tahiti">Tahiti</option>
                               <option value="Taiwan">Taiwan</option>
                               <option value="Tajikistan">Tajikistan</option>
                               <option value="Tanzania">Tanzania</option>
                               <option value="Thailand">Thailand</option>
                               <option value="Togo">Togo</option>
                               <option value="Tokelau">Tokelau</option>
                               <option value="Tonga">Tonga</option>
                               <option value="Trinidad & Tobago">Trinidad & Tobago</option>
                               <option value="Tunisia">Tunisia</option>
                               <option value="Turkey">Turkey</option>
                               <option value="Turkmenistan">Turkmenistan</option>
                               <option value="Turks & Caicos Is">Turks & Caicos Is</option>
                               <option value="Tuvalu">Tuvalu</option>
                               <option value="Uganda">Uganda</option>
                               <option value="United Kingdom">United Kingdom</option>
                               <option value="Ukraine">Ukraine</option>
                               <option value="United Arab Erimates">United Arab Emirates</option>
                               <option value="United States of America">United States of America</option>
                               <option value="Uraguay">Uruguay</option>
                               <option value="Uzbekistan">Uzbekistan</option>
                               <option value="Vanuatu">Vanuatu</option>
                               <option value="Vatican City State">Vatican City State</option>
                               <option value="Venezuela">Venezuela</option>
                               <option value="Vietnam">Vietnam</option>
                               <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
                               <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
                               <option value="Wake Island">Wake Island</option>
                               <option value="Wallis & Futana Is">Wallis & Futana Is</option>
                               <option value="Yemen">Yemen</option>
                               <option value="Zaire">Zaire</option>
                               <option value="Zambia">Zambia</option>
                               <option value="Zimbabwe">Zimbabwe</option>
                            </select>
                        </div>
                      </div>
                      <div class="ln_solid"></div>
                      <div class="x_title">
                        <h2>Primary Banking Details <small>Enter accounts details</small></h2>
                        <div class="clearfix"></div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Bank Name: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_bank" required placeholder="Enter bank name" name="biz_bank" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Bank Branch: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_bank_branch" required placeholder="Enter bank branch" name="biz_bank_branch" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Account #: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_bank_account" required placeholder="Enter bank account number" name="biz_bank_account" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Currency: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12" id="first_currency">
                          <select id="biz_bank_account_type" name="biz_bank_account_type" class="form-control col-md-7 col-xs-12">
                            <option value="">Select Type</option>
                            <?php 
                              $accounts = array(
                                "AED" => "United Arab Emirates Dirham",
                                "AFN" => "Afghan Afghani",
                                "ALL" => "Albanian Lek",
                                "AMD" => "Armenian Dram",
                                "ANG" => "Netherlands Antillean Guilder",
                                "AOA" => "Angolan Kwanza",
                                "ARS" => "Argentine Peso",
                                "AUD" => "Australian Dollar",
                                "AWG" => "Aruban Florin",
                                "AZN" => "Azerbaijani Manat",
                                "BAM" => "Bosnia-Herzegovina Convertible Mark",
                                "BBD" => "Barbadian Dollar",
                                "BDT" => "Bangladeshi Taka",
                                "BGN" => "Bulgarian Lev",
                                "BHD" => "Bahraini Dinar",
                                "BIF" => "Burundian Franc",
                                "BMD" => "Bermudan Dollar",
                                "BND" => "Brunei Dollar",
                                "BOB" => "Bolivian Boliviano",
                                "BRL" => "Brazilian Real",
                                "BSD" => "Bahamian Dollar",
                                "BTC" => "Bitcoin",
                                "BTN" => "Bhutanese Ngultrum",
                                "BWP" => "Botswanan Pula",
                                "BYN" => "Belarusian Ruble",
                                "BZD" => "Belize Dollar",
                                "CAD" => "Canadian Dollar",
                                "CDF" => "Congolese Franc",
                                "CHF" => "Swiss Franc",
                                "CLF" => "Chilean Unit of Account (UF)",
                                "CLP" => "Chilean Peso",
                                "CNH" => "Chinese Yuan (Offshore)",
                                "CNY" => "Chinese Yuan",
                                "COP" => "Colombian Peso",
                                "CRC" => "Costa Rican Colón",
                                "CUC" => "Cuban Convertible Peso",
                                "CUP" => "Cuban Peso",
                                "CVE" => "Cape Verdean Escudo",
                                "CZK" => "Czech Republic Koruna",
                                "DJF" => "Djiboutian Franc",
                                "DKK" => "Danish Krone",
                                "DOP" => "Dominican Peso",
                                "DZD" => "Algerian Dinar",
                                "EGP" => "Egyptian Pound",
                                "ERN" => "Eritrean Nakfa",
                                "ETB" => "Ethiopian Birr",
                                "EUR" => "Euro",
                                "FJD" => "Fijian Dollar",
                                "FKP" => "Falkland Islands Pound",
                                "GBP" => "British Pound Sterling",
                                "GEL" => "Georgian Lari",
                                "GGP" => "Guernsey Pound",
                                "GHS" => "Ghanaian Cedi",
                                "GIP" => "Gibraltar Pound",
                                "GMD" => "Gambian Dalasi",
                                "GNF" => "Guinean Franc",
                                "GTQ" => "Guatemalan Quetzal",
                                "GYD" => "Guyanaese Dollar",
                                "HKD" => "Hong Kong Dollar",
                                "HNL" => "Honduran Lempira",
                                "HRK" => "Croatian Kuna",
                                "HTG" => "Haitian Gourde",
                                "HUF" => "Hungarian Forint",
                                "IDR" => "Indonesian Rupiah",
                                "ILS" => "Israeli New Sheqel",
                                "IMP" => "Manx pound",
                                "INR" => "Indian Rupee",
                                "IQD" => "Iraqi Dinar",
                                "IRR" => "Iranian Rial",
                                "ISK" => "Icelandic Króna",
                                "JEP" => "Jersey Pound",
                                "JMD" => "Jamaican Dollar",
                                "JOD" => "Jordanian Dinar",
                                "JPY" => "Japanese Yen",
                                "KES" => "Kenyan Shilling",
                                "KGS" => "Kyrgystani Som",
                                "KHR" => "Cambodian Riel",
                                "KMF" => "Comorian Franc",
                                "KPW" => "North Korean Won",
                                "KRW" => "South Korean Won",
                                "KWD" => "Kuwaiti Dinar",
                                "KYD" => "Cayman Islands Dollar",
                                "KZT" => "Kazakhstani Tenge",
                                "LAK" => "Laotian Kip",
                                "LBP" => "Lebanese Pound",
                                "LKR" => "Sri Lankan Rupee",
                                "LRD" => "Liberian Dollar",
                                "LSL" => "Lesotho Loti",
                                "LYD" => "Libyan Dinar",
                                "MAD" => "Moroccan Dirham",
                                "MDL" => "Moldovan Leu",
                                "MGA" => "Malagasy Ariary",
                                "MKD" => "Macedonian Denar",
                                "MMK" => "Myanma Kyat",
                                "MNT" => "Mongolian Tugrik",
                                "MOP" => "Macanese Pataca",
                                "MRU" => "Mauritanian Ouguiya",
                                "MUR" => "Mauritian Rupee",
                                "MVR" => "Maldivian Rufiyaa",
                                "MWK" => "Malawian Kwacha",
                                "MXN" => "Mexican Peso",
                                "MYR" => "Malaysian Ringgit",
                                "MZN" => "Mozambican Metical",
                                "NAD" => "Namibian Dollar",
                                "NGN" => "Nigerian Naira",
                                "NIO" => "Nicaraguan Córdoba",
                                "NOK" => "Norwegian Krone",
                                "NPR" => "Nepalese Rupee",
                                "NZD" => "New Zealand Dollar",
                                "OMR" => "Omani Rial",
                                "PAB" => "Panamanian Balboa",
                                "PEN" => "Peruvian Nuevo Sol",
                                "PGK" => "Papua New Guinean Kina",
                                "PHP" => "Philippine Peso",
                                "PKR" => "Pakistani Rupee",
                                "PLN" => "Polish Zloty",
                                "PYG" => "Paraguayan Guarani",
                                "QAR" => "Qatari Rial",
                                "RON" => "Romanian Leu",
                                "RSD" => "Serbian Dinar",
                                "RUB" => "Russian Ruble",
                                "RWF" => "Rwandan Franc",
                                "SAR" => "Saudi Riyal",
                                "SBD" => "Solomon Islands Dollar",
                                "SCR" => "Seychellois Rupee",
                                "SDG" => "Sudanese Pound",
                                "SEK" => "Swedish Krona",
                                "SGD" => "Singapore Dollar",
                                "SHP" => "Saint Helena Pound",
                                "SLL" => "Sierra Leonean Leone",
                                "SOS" => "Somali Shilling",
                                "SRD" => "Surinamese Dollar",
                                "SSP" => "South Sudanese Pound",
                                "STD" => "São Tomé and Príncipe Dobra (pre-2018)",
                                "STN" => "São Tomé and Príncipe Dobra",
                                "SVC" => "Salvadoran Colón",
                                "SYP" => "Syrian Pound",
                                "SZL" => "Swazi Lilangeni",
                                "THB" => "Thai Baht",
                                "TJS" => "Tajikistani Somoni",
                                "TMT" => "Turkmenistani Manat",
                                "TND" => "Tunisian Dinar",
                                "TOP" => "Tongan Pa'anga",
                                "TRY" => "Turkish Lira",
                                "TTD" => "Trinidad and Tobago Dollar",
                                "TWD" => "New Taiwan Dollar",
                                "TZS" => "Tanzanian Shilling",
                                "UAH" => "Ukrainian Hryvnia",
                                "UGX" => "Ugandan Shilling",
                                "USD" => "United States Dollar",
                                "UYU" => "Uruguayan Peso",
                                "UZS" => "Uzbekistan Som",
                                "VEF" => "Venezuelan Bolívar Fuerte (Old)",
                                "VES" => "Venezuelan Bolívar Soberano",
                                "VND" => "Vietnamese Dong",
                                "VUV" => "Vanuatu Vatu",
                                "WST" => "Samoan Tala",
                                "XAF" => "CFA Franc BEAC",
                                "XAG" => "Silver Ounce",
                                "XAU" => "Gold Ounce",
                                "XCD" => "East Caribbean Dollar",
                                "XDR" => "Special Drawing Rights",
                                "XOF" => "CFA Franc BCEAO",
                                "XPD" => "Palladium Ounce",
                                "XPF" => "CFP Franc",
                                "XPT" => "Platinum Ounce",
                                "YER" => "Yemeni Rial",
                                "ZAR" => "South African Rand",
                                "ZMW" => "Zambian Kwacha",
                                "ZWL" => "Zimbabwean Dollar"
                              );

                              foreach($accounts as $k => $c){
                                echo '<option value="'.$k.'">'.$c.'</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">SWIFT Code: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_bank_swift" placeholder="Enter bank account swift code" required name="biz_bank_swift" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="x_title">
                        <h3>Secondary Banking Details</h3>
                        <div class="clearfix"></div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Bank Name: <span class="required"></span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz__second_bank" placeholder="Enter bank name" name="biz__second_bank" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Bank Branch: <span class="required"></span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_second_bank_branch" placeholder="Enter bank branch" name="biz_second_bank_branch" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Account #: <span class="required"></span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_second_bank_account" placeholder="Enter bank account number" name="biz_second_bank_account" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Currency: <span class="required"></span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12" id="second_currency">
                          <select id="biz_bank_account_type" name="biz_bank_account_type" class="form-control col-md-7 col-xs-12">
                            <option value="">Select Type</option>
                            <?php 
                              $accounts = array(
                                "AED" => "United Arab Emirates Dirham",
                                "AFN" => "Afghan Afghani",
                                "ALL" => "Albanian Lek",
                                "AMD" => "Armenian Dram",
                                "ANG" => "Netherlands Antillean Guilder",
                                "AOA" => "Angolan Kwanza",
                                "ARS" => "Argentine Peso",
                                "AUD" => "Australian Dollar",
                                "AWG" => "Aruban Florin",
                                "AZN" => "Azerbaijani Manat",
                                "BAM" => "Bosnia-Herzegovina Convertible Mark",
                                "BBD" => "Barbadian Dollar",
                                "BDT" => "Bangladeshi Taka",
                                "BGN" => "Bulgarian Lev",
                                "BHD" => "Bahraini Dinar",
                                "BIF" => "Burundian Franc",
                                "BMD" => "Bermudan Dollar",
                                "BND" => "Brunei Dollar",
                                "BOB" => "Bolivian Boliviano",
                                "BRL" => "Brazilian Real",
                                "BSD" => "Bahamian Dollar",
                                "BTC" => "Bitcoin",
                                "BTN" => "Bhutanese Ngultrum",
                                "BWP" => "Botswanan Pula",
                                "BYN" => "Belarusian Ruble",
                                "BZD" => "Belize Dollar",
                                "CAD" => "Canadian Dollar",
                                "CDF" => "Congolese Franc",
                                "CHF" => "Swiss Franc",
                                "CLF" => "Chilean Unit of Account (UF)",
                                "CLP" => "Chilean Peso",
                                "CNH" => "Chinese Yuan (Offshore)",
                                "CNY" => "Chinese Yuan",
                                "COP" => "Colombian Peso",
                                "CRC" => "Costa Rican Colón",
                                "CUC" => "Cuban Convertible Peso",
                                "CUP" => "Cuban Peso",
                                "CVE" => "Cape Verdean Escudo",
                                "CZK" => "Czech Republic Koruna",
                                "DJF" => "Djiboutian Franc",
                                "DKK" => "Danish Krone",
                                "DOP" => "Dominican Peso",
                                "DZD" => "Algerian Dinar",
                                "EGP" => "Egyptian Pound",
                                "ERN" => "Eritrean Nakfa",
                                "ETB" => "Ethiopian Birr",
                                "EUR" => "Euro",
                                "FJD" => "Fijian Dollar",
                                "FKP" => "Falkland Islands Pound",
                                "GBP" => "British Pound Sterling",
                                "GEL" => "Georgian Lari",
                                "GGP" => "Guernsey Pound",
                                "GHS" => "Ghanaian Cedi",
                                "GIP" => "Gibraltar Pound",
                                "GMD" => "Gambian Dalasi",
                                "GNF" => "Guinean Franc",
                                "GTQ" => "Guatemalan Quetzal",
                                "GYD" => "Guyanaese Dollar",
                                "HKD" => "Hong Kong Dollar",
                                "HNL" => "Honduran Lempira",
                                "HRK" => "Croatian Kuna",
                                "HTG" => "Haitian Gourde",
                                "HUF" => "Hungarian Forint",
                                "IDR" => "Indonesian Rupiah",
                                "ILS" => "Israeli New Sheqel",
                                "IMP" => "Manx pound",
                                "INR" => "Indian Rupee",
                                "IQD" => "Iraqi Dinar",
                                "IRR" => "Iranian Rial",
                                "ISK" => "Icelandic Króna",
                                "JEP" => "Jersey Pound",
                                "JMD" => "Jamaican Dollar",
                                "JOD" => "Jordanian Dinar",
                                "JPY" => "Japanese Yen",
                                "KES" => "Kenyan Shilling",
                                "KGS" => "Kyrgystani Som",
                                "KHR" => "Cambodian Riel",
                                "KMF" => "Comorian Franc",
                                "KPW" => "North Korean Won",
                                "KRW" => "South Korean Won",
                                "KWD" => "Kuwaiti Dinar",
                                "KYD" => "Cayman Islands Dollar",
                                "KZT" => "Kazakhstani Tenge",
                                "LAK" => "Laotian Kip",
                                "LBP" => "Lebanese Pound",
                                "LKR" => "Sri Lankan Rupee",
                                "LRD" => "Liberian Dollar",
                                "LSL" => "Lesotho Loti",
                                "LYD" => "Libyan Dinar",
                                "MAD" => "Moroccan Dirham",
                                "MDL" => "Moldovan Leu",
                                "MGA" => "Malagasy Ariary",
                                "MKD" => "Macedonian Denar",
                                "MMK" => "Myanma Kyat",
                                "MNT" => "Mongolian Tugrik",
                                "MOP" => "Macanese Pataca",
                                "MRU" => "Mauritanian Ouguiya",
                                "MUR" => "Mauritian Rupee",
                                "MVR" => "Maldivian Rufiyaa",
                                "MWK" => "Malawian Kwacha",
                                "MXN" => "Mexican Peso",
                                "MYR" => "Malaysian Ringgit",
                                "MZN" => "Mozambican Metical",
                                "NAD" => "Namibian Dollar",
                                "NGN" => "Nigerian Naira",
                                "NIO" => "Nicaraguan Córdoba",
                                "NOK" => "Norwegian Krone",
                                "NPR" => "Nepalese Rupee",
                                "NZD" => "New Zealand Dollar",
                                "OMR" => "Omani Rial",
                                "PAB" => "Panamanian Balboa",
                                "PEN" => "Peruvian Nuevo Sol",
                                "PGK" => "Papua New Guinean Kina",
                                "PHP" => "Philippine Peso",
                                "PKR" => "Pakistani Rupee",
                                "PLN" => "Polish Zloty",
                                "PYG" => "Paraguayan Guarani",
                                "QAR" => "Qatari Rial",
                                "RON" => "Romanian Leu",
                                "RSD" => "Serbian Dinar",
                                "RUB" => "Russian Ruble",
                                "RWF" => "Rwandan Franc",
                                "SAR" => "Saudi Riyal",
                                "SBD" => "Solomon Islands Dollar",
                                "SCR" => "Seychellois Rupee",
                                "SDG" => "Sudanese Pound",
                                "SEK" => "Swedish Krona",
                                "SGD" => "Singapore Dollar",
                                "SHP" => "Saint Helena Pound",
                                "SLL" => "Sierra Leonean Leone",
                                "SOS" => "Somali Shilling",
                                "SRD" => "Surinamese Dollar",
                                "SSP" => "South Sudanese Pound",
                                "STD" => "São Tomé and Príncipe Dobra (pre-2018)",
                                "STN" => "São Tomé and Príncipe Dobra",
                                "SVC" => "Salvadoran Colón",
                                "SYP" => "Syrian Pound",
                                "SZL" => "Swazi Lilangeni",
                                "THB" => "Thai Baht",
                                "TJS" => "Tajikistani Somoni",
                                "TMT" => "Turkmenistani Manat",
                                "TND" => "Tunisian Dinar",
                                "TOP" => "Tongan Pa'anga",
                                "TRY" => "Turkish Lira",
                                "TTD" => "Trinidad and Tobago Dollar",
                                "TWD" => "New Taiwan Dollar",
                                "TZS" => "Tanzanian Shilling",
                                "UAH" => "Ukrainian Hryvnia",
                                "UGX" => "Ugandan Shilling",
                                "USD" => "United States Dollar",
                                "UYU" => "Uruguayan Peso",
                                "UZS" => "Uzbekistan Som",
                                "VEF" => "Venezuelan Bolívar Fuerte (Old)",
                                "VES" => "Venezuelan Bolívar Soberano",
                                "VND" => "Vietnamese Dong",
                                "VUV" => "Vanuatu Vatu",
                                "WST" => "Samoan Tala",
                                "XAF" => "CFA Franc BEAC",
                                "XAG" => "Silver Ounce",
                                "XAU" => "Gold Ounce",
                                "XCD" => "East Caribbean Dollar",
                                "XDR" => "Special Drawing Rights",
                                "XOF" => "CFA Franc BCEAO",
                                "XPD" => "Palladium Ounce",
                                "XPF" => "CFP Franc",
                                "XPT" => "Platinum Ounce",
                                "YER" => "Yemeni Rial",
                                "ZAR" => "South African Rand",
                                "ZMW" => "Zambian Kwacha",
                                "ZWL" => "Zimbabwean Dollar"
                              );

                              foreach($accounts as $k => $c){
                                echo '<option value="'.$k.'">'.$c.'</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">SWIFT Code: <span class="required"></span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="biz_bank_swift" placeholder="Enter bank account swift code" name="biz_bank_swift" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <button class="btn btn-primary" type="reset">Reset</button>
                          <button type="submit" class="btn btn-success" name="btnSave">Submit</button>
                        </div>
                      </div>  
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <script type="text/javascript">
          window.addEventListener('load', function () {
            
             $(document).ready(function () { 
  
                

            });

          });
          </script>
        <!-- /page content -->