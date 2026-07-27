<!--商品管理-->
                    <div class="tab-pane" id="memberInfo2" role="tabpanel">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"></h5>
                            <div class="card-text container">
                            <!-- <div class="container"> -->
                                <div class="row row-cols-2 row-cols-lg-3 g-2">
                                <script>
                                    $(function(){
                                        let i=$(".opt_item").length+1;
                                        $(".bi-plus-circle-dotted").click(function(){
                                            $(this).before(`<br><input type=\"text\" name=\"options[]\" class=\"border-0 rounded-pill mt-1 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-dash-circle-dotted me-2" viewBox="0 0 16 16">
                                                                <path d="M8 0q-.264 0-.523.017l.064.998a7 7 0 0 1 .918 0l.064-.998A8 8 0 0 0 8 0M6.44.152q-.52.104-1.012.27l.321.948q.43-.147.884-.237L6.44.153zm4.132.271a8 8 0 0 0-1.011-.27l-.194.98q.453.09.884.237zm1.873.925a8 8 0 0 0-.906-.524l-.443.896q.413.205.793.459zM4.46.824q-.471.233-.905.524l.556.83a7 7 0 0 1 .793-.458zM2.725 1.985q-.394.346-.74.74l.752.66q.303-.345.648-.648zm11.29.74a8 8 0 0 0-.74-.74l-.66.752q.346.303.648.648zm1.161 1.735a8 8 0 0 0-.524-.905l-.83.556q.254.38.458.793l.896-.443zM1.348 3.555q-.292.433-.524.906l.896.443q.205-.413.459-.793zM.423 5.428a8 8 0 0 0-.27 1.011l.98.194q.09-.453.237-.884zM15.848 6.44a8 8 0 0 0-.27-1.012l-.948.321q.147.43.237.884zM.017 7.477a8 8 0 0 0 0 1.046l.998-.064a7 7 0 0 1 0-.918zM16 8a8 8 0 0 0-.017-.523l-.998.064a7 7 0 0 1 0 .918l.998.064A8 8 0 0 0 16 8M.152 9.56q.104.52.27 1.012l.948-.321a7 7 0 0 1-.237-.884l-.98.194zm15.425 1.012q.168-.493.27-1.011l-.98-.194q-.09.453-.237.884zM.824 11.54a8 8 0 0 0 .524.905l.83-.556a7 7 0 0 1-.458-.793zm13.828.905q.292-.434.524-.906l-.896-.443q-.205.413-.459.793zm-12.667.83q.346.394.74.74l.66-.752a7 7 0 0 1-.648-.648zm11.29.74q.394-.346.74-.74l-.752-.66q-.302.346-.648.648zm-1.735 1.161q.471-.233.905-.524l-.556-.83a7 7 0 0 1-.793.458zm-7.985-.524q.434.292.906.524l.443-.896a7 7 0 0 1-.793-.459zm1.873.925q.493.168 1.011.27l.194-.98a7 7 0 0 1-.884-.237zm4.132.271a8 8 0 0 0 1.012-.27l-.321-.948a7 7 0 0 1-.884.237l.194.98zm-2.083.135a8 8 0 0 0 1.046 0l-.064-.998a7 7 0 0 1-.918 0zM4.5 7.5a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1z"/>
                                                            </svg>`);
                                            $(this).parentsUntil("table").find(".opt_img").append(`<input type=\"file\" name=\"itemimg${i}\" accept=\"image/*\" class=\"py-1 mt-1\" style=\"width:5rem;\">`);
                                            $(this).parentsUntil("table").find(".opt_sold").append(`<br><input type=\"text\" name=\"sold${i}\" class=\"border-0 rounded-pill mt-1 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">`);
                                            $(this).parentsUntil("table").find(".opt_stock").append(`<br><input type=\"text\" name=\"stock${i}\" class=\"border-0 rounded-pill mt-1 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">`);
                                            $(this).parentsUntil("table").find(".opt_price").append(`<br><input type=\"text\" name=\"price${i}\" class=\"border-0 rounded-pill mt-1 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">`);
                                        
                                        
                                            $(".bi-dash-circle-dotted").click(function(){
                                                console.log($(this).parentsUntil("table").find(".opt_item>input").length);
                                                if($(this).parentsUntil("table").find(".opt_item>input").length>1){
                                                    $(this).parentsUntil("table").find(".opt_img>input:last-child,.opt_img>br:last").remove();
                                                    $(this).parentsUntil("table").find(".opt_sold>input:last-child,.opt_sold>br:last").remove();
                                                    $(this).parentsUntil("table").find(".opt_stock>input:last-child,.opt_stock>br:last").remove();
                                                    $(this).parentsUntil("table").find(".opt_price>input:last-child,.opt_price>br:last").remove();
                                                    $(this).parentsUntil("table").find(".opt_item>input:last,.opt_item>svg:nth-last-child(2),.opt_item>br:last").remove();
                                                };
                                            });
                                        });
                                        
                                    })
                                    

                                </script>
                                <?php 
                                    $x=0;
                                    $i=0;
                                    //min-height:18rem;max-height:20rem;min-width:12rem;max-width:14rem
                                    if($table=mysqli_query($link, "SELECT * FROM goods_item")){
                                        while($m=mysqli_fetch_array($table)){
                                            $name=$m['name']??"暫無資料";
                                            $class=$m['class']??"暫無資料";
                                            // $options=explode(',',$m['options'])??"暫無資料";
                                            // $n=count($options)??0;
                                            $sold=explode(',',$m['sold'])??"暫無資料";
                                            $stock=explode(',',$m['stock'])??"暫無資料";
                                            $price=explode(',',$m['price'])??"暫無資料";
                                            $intro_spec=$m['intro_spec']??"暫無資料";
                                            $intro_place=$m['intro_place']??"暫無資料";
                                            $intro_manu=$m['intro_manufacture']??"暫無資料";
                                            $intro_ingredient=$m['intro_ingredient']??"暫無資料";
                                            $intro_contime=$m['intro_conserve_time']??"暫無資料";
                                            $intro_conway=$m['intro_conserve_way']??"暫無資料";
                                            $intro_deliver=$m['intro_deliver']??"暫無資料";
                                            $intro_feature=$m['intro_feature']??"暫無資料";
                                            $intro_apply=$m['intro_apply']??"暫無資料";
                                            $intro_warning=$m['intro_waring']??"暫無資料";
                                            $note=$m['note']??"暫無資料";
                                            echo "<div class=\"col editItem p-2\" style=\"\">
                                                    <div class=\"border border-2 rounded-2 position-relative text-center h-100 py-2\">
                                                        <!-- 更改 -->
                                                        <div class=\"modal fade\" id=\"edit_item$i\" data-bs-backdrop=\"static\" data-bs-keyboard=\"false\" tabindex=\"-1\" aria-labelledby=\"staticBackdropLabel\" aria-hidden=\"true\" style=\"z-index:1090;\">
                                                            <div class=\"modal-dialog modal-dialog-centered modal-dialog-scrollable\">
                                                                <div class=\"modal-content secondaryBack primaryText\">
                                                                    <div class=\"modal-header\">
                                                                        <h5 class=\"modal-title\"></h5>
                                                                    </div>
                                                                    <div class=\"modal-body\">
                                                                        <form action=\"item.php?type=edit&item=$name\" id=\"item_edit$i\" name=\"member_edit\" method=\"POST\">
                                                                            <table class=\"w-100\" style=\"border-collapse:separate;border-spacing: 1em;\">
                                                                                <tbody class=\"w-100\">
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">品名</th>
                                                                                        <td class=\"text-start\">
                                                                                            <input type=\"text\" name=\"itemname\" class=\"border-0 rounded-pill p-2\" style=\"background-color: rgba(255,255,255,0.7);\" value=\"$name\">
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">類別</th>
                                                                                        <td class=\"text-start\">
                                                                                            <select class=\"form-select\">
                                                                                                <option value=\"巧克力\"".($class=='巧克力'?" selected":"").">巧克力</option>
                                                                                                <option value=\"乳製品\"".($class=='乳製品'?" selected":"").">乳製品</option>
                                                                                                <option value=\"各式糖類\"".($class=='各式糖類'?" selected":"").">各式糖類</option>
                                                                                                <option value=\"烘焙用粉\"".($class=='烘焙用粉'?" selected":"").">烘焙用粉</option>
                                                                                                <option value=\"冷藏區\"".($class=='冷藏區'?" selected":"").">冷藏區</option>
                                                                                                <option value=\"烘焙工具\"".($class=='烘焙工具'?" selected":"").">烘焙工具</option>
                                                                                                <option value=\"烘焙模具\"".($class=='烘焙模具'?" selected":"").">烘焙模具</option>
                                                                                                <option value=\"包裝材料\"".($class=='包裝材料'?" selected":"").">包裝材料</option>
                                                                                            </select>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">選項</th>
                                                                                        <td class=\"text-start opt_item\">";
                                            foreach(explode(',',$m["options"]) as $x){
                                                echo "<input type=\"text\" name=\"options[]\" class=\"border-0 rounded-pill mt-1 p-2\" style=\"background-color: rgba(255,255,255,0.7)\" value=\"$x\">";
                                            }                                        
                                            echo "                                          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"#543c26\" class=\"bi bi-plus-circle-dotted\" viewBox=\"0 0 16 16\">
                                                                                                <path d=\"M8 0q-.264 0-.523.017l.064.998a7 7 0 0 1 .918 0l.064-.998A8 8 0 0 0 8 0M6.44.152q-.52.104-1.012.27l.321.948q.43-.147.884-.237L6.44.153zm4.132.271a8 8 0 0 0-1.011-.27l-.194.98q.453.09.884.237zm1.873.925a8 8 0 0 0-.906-.524l-.443.896q.413.205.793.459zM4.46.824q-.471.233-.905.524l.556.83a7 7 0 0 1 .793-.458zM2.725 1.985q-.394.346-.74.74l.752.66q.303-.345.648-.648zm11.29.74a8 8 0 0 0-.74-.74l-.66.752q.346.303.648.648zm1.161 1.735a8 8 0 0 0-.524-.905l-.83.556q.254.38.458.793l.896-.443zM1.348 3.555q-.292.433-.524.906l.896.443q.205-.413.459-.793zM.423 5.428a8 8 0 0 0-.27 1.011l.98.194q.09-.453.237-.884zM15.848 6.44a8 8 0 0 0-.27-1.012l-.948.321q.147.43.237.884zM.017 7.477a8 8 0 0 0 0 1.046l.998-.064a7 7 0 0 1 0-.918zM16 8a8 8 0 0 0-.017-.523l-.998.064a7 7 0 0 1 0 .918l.998.064A8 8 0 0 0 16 8M.152 9.56q.104.52.27 1.012l.948-.321a7 7 0 0 1-.237-.884l-.98.194zm15.425 1.012q.168-.493.27-1.011l-.98-.194q-.09.453-.237.884zM.824 11.54a8 8 0 0 0 .524.905l.83-.556a7 7 0 0 1-.458-.793zm13.828.905q.292-.434.524-.906l-.896-.443q-.205.413-.459.793zm-12.667.83q.346.394.74.74l.66-.752a7 7 0 0 1-.648-.648zm11.29.74q.394-.346.74-.74l-.752-.66q-.302.346-.648.648zm-1.735 1.161q.471-.233.905-.524l-.556-.83a7 7 0 0 1-.793.458zm-7.985-.524q.434.292.906.524l.443-.896a7 7 0 0 1-.793-.459zm1.873.925q.493.168 1.011.27l.194-.98a7 7 0 0 1-.884-.237zm4.132.271a8 8 0 0 0 1.012-.27l-.321-.948a7 7 0 0 1-.884.237l.194.98zm-2.083.135a8 8 0 0 0 1.046 0l-.064-.998a7 7 0 0 1-.918 0zM8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3z\"/>
                                                                                            </svg>    
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">商品照</th>
                                                                                        <td class=\"opt_img text-start\">";
                                            foreach(explode(',',$m['img']) as $x){
                                                echo "<img src=$x alt=\"商品照\" class=\"rounded-2 me-1\" style=\"width:7rem;\">";
                                            }                                            
                                                                                            
                                            echo "                                         <input type=\"file\" name=\"itemimg[]\" accept=\"image/*\" class=\"py-1\" style=\"width:5rem;\">
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">銷售量</th>
                                                                                        <td class=\"opt_sold text-start\">";
                                            foreach($sold as $x){
                                                echo "<input type=\"text\" name=\"sold[]\" class=\"border-0 rounded-pill p-2\" style=\"background-color: rgba(255,255,255,0.7);\" value=\"$x\">";
                                            }
                                            echo "                                      </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">庫存量</th>
                                                                                        <td class=\"opt_stock text-start\">";
                                            foreach($stock as $x){     
                                                echo "<input type=\"text\" name=\"stock[]\" class=\"border-0 rounded-pill p-2\" style=\"background-color: rgba(255,255,255,0.7);\" value=\"$x\">";                                       
                                            }
                                            echo "                                    </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">價格</th>
                                                                                        <td class=\"opt_price text-start\">";
                                            foreach($price as $x){
                                                echo "<input type=\"text\" name=\"price[]\" class=\"border-0 rounded-pill p-2\" style=\"background-color: rgba(255,255,255,0.7);\" value=\"$x\">";                    
                                            }
                                            echo "                                      </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">商品介紹</th>
                                                                                        <td>
                                                                                            <div class=\"row\">
                                                                                                <div class=\"col-4\">
                                                                                                    <ul class=\"nav nav-tabs nav-pills flex-column card-header-tabs justify-content-bottom ms-2\" role=\"tablist\">
                                                                                                        <li class=\"nav-item\">
                                                                                                            <button class=\"nav-link primaryText active\" data-bs-toggle=\"pill\" data-bs-target=\"#itemInfo$i"."_1\" type=\"button\" role=\"tab\">產品規格</button>
                                                                                                        </li>
                                                                                                        <li class=\"nav-item\">
                                                                                                            <button class=\"nav-link primaryText\" data-bs-toggle=\"pill\" data-bs-target=\"#itemInfo$i"."_2\" type=\"button\" role=\"tab\">產源</button>
                                                                                                        </li>
                                                                                                        <li class=\"nav-item\">
                                                                                                            <button class=\"nav-link primaryText\" data-bs-toggle=\"pill\" data-bs-target=\"#itemInfo$i"."_3\" type=\"button\" role=\"tab\">成分</button>
                                                                                                        </li>
                                                                                                        <li class=\"nav-item\">
                                                                                                            <button class=\"nav-link primaryText\" data-bs-toggle=\"pill\" data-bs-target=\"#itemInfo$i"."_4\" type=\"button\" role=\"tab\">保存時間/方式</button>
                                                                                                        </li>
                                                                                                        <li class=\"nav-item\">
                                                                                                            <button class=\"nav-link primaryText\" data-bs-toggle=\"pill\" data-bs-target=\"#itemInfo$i"."_5\" type=\"button\" role=\"tab\">產品特色/用途</button>
                                                                                                        </li>
                                                                                                        <li class=\"nav-item\">
                                                                                                            <button class=\"nav-link primaryText\" data-bs-toggle=\"pill\" data-bs-target=\"#itemInfo$i"."_6\" type=\"button\" role=\"tab\">警告</button>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                                <div class=\"tab-content col-8\">
                                                                                                <!--產品說明-->
                                                                                                    <!--規格-->
                                                                                                    <div class=\"tab-pane show active\" id=\"itemInfo$i"."_1\" role=\"tabpanel\">
                                                                                                        <div class=\"card-body mx-2\">
                                                                                                            <p class=\"card-text mb-4\">
                                                                                                                <select class=\"form-select\" aria-label=\"Default select example\">
                                                                                                                    <option".($intro_deliver==1?"":"selected") .">常溫</option>
                                                                                                                    <option".($intro_deliver==1?"selected":"") ." value=\"cold\">冷藏</option>
                                                                                                                </select>
                                                                                                                <label for=\"spec\">規格</label>
                                                                                                                <input type=\"text\" name=\"spec\" class=\"border-0 rounded-pill p-2\" style=\"background-color: rgba(255,255,255,0.7);\" value=\"$intro_spec\">
                                                                                                            </p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <!--產源-->
                                                                                                    <div class=\"tab-pane\" id=\"itemInfo$i"."_2\" role=\"tabpanel\">
                                                                                                        <div class=\"card-body mx-2\">
                                                                                                            <p class=\"card-text mb-4\">
                                                                                                                <label for=\"spec\">產地</label>
                                                                                                                <input type=\"text\" name=\"place\" class=\"border-0 rounded-pill p-2\" style=\"background-color: rgba(255,255,255,0.7);\" value=\"$intro_place\">
                                                                                                                <label for=\"spec\">製造商</label>
                                                                                                                <input type=\"text\" name=\"manu\" class=\"border-0 rounded-pill p-2\" style=\"background-color: rgba(255,255,255,0.7);\" value=\"$intro_manu\">
                                                                                                            </p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <!--成分-->
                                                                                                    <div class=\"tab-pane\" id=\"itemInfo$i"."_3\" role=\"tabpanel\">
                                                                                                        <div class=\"card-body mx-2\">
                                                                                                            <p class=\"card-text mb-4\">
                                                                                                                <textarea name=\"ingredient\" rows=\"4\" cols=\"30\" class=\"border-0 rounded-2 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">$intro_ingredient</textarea>                                 
                                                                                                            </p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <!--保存-->
                                                                                                    <div class=\"tab-pane\" id=\"itemInfo$i"."_4\" role=\"tabpanel\">
                                                                                                        <div class=\"card-body mx-2\">
                                                                                                            <p class=\"card-text mb-4\">
                                                                                                                <label for=\"contime\">保存時間</label>
                                                                                                                <input type=\"text\" name=\"contime\" class=\"border-0 rounded-pill p-2\" style=\"background-color: rgba(255,255,255,0.7);\" value=\"$intro_contime\">
                                                                                                                <label for=\"conway\">保存方式</label>
                                                                                                                <textarea name=\"conway\" rows=\"4\" cols=\"30\" class=\"border-0 rounded-2 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">$intro_conway</textarea>
                                                                                                                
                                                                                                            </p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <!--特色/應用-->
                                                                                                    <div class=\"tab-pane\" id=\"itemInfo$i"."_5\" role=\"tabpanel\">
                                                                                                        <div class=\"card-body mx-2\">
                                                                                                            <p class=\"card-text mb-4\">
                                                                                                                <label for=\"feature\">產品特色</label>
                                                                                                                <textarea name=\"feature\" rows=\"4\" cols=\"30\" class=\"border-0 rounded-2 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">$intro_feature</textarea>
                                                                                                                <label for=\"apply\">產品功用</label>
                                                                                                                <textarea name=\"apply\" rows=\"4\" cols=\"30\" class=\"border-0 rounded-2 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">$intro_apply</textarea>
                                                                                                            </p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <!--警告-->
                                                                                                    <div class=\"tab-pane\" id=\"itemInfo$i"."_6\" role=\"tabpanel\">
                                                                                                        <div class=\"card-body mx-2\">
                                                                                                            <p class=\"card-text mb-4\">
                                                                                                                <textarea rows=\"4\" cols=\"30\" name=\"warning\" class=\"border-0 rounded-2 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">$intro_warning</textarea>
                                                                                                            </p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th class=\"h5 text-center fw-bold\">備註</th>
                                                                                        <td><textarea rows=\"4\" cols=\"30\" name=\"itemnote\" class=\"border-0 rounded-2 p-2\" style=\"background-color: rgba(255,255,255,0.7);\">$note</textarea></td>
                                                                                    </tr>
                                                                                </tbody>    
                                                                            </table>
                                                                        </form>
                                                                    </div>
                                                                    <div class=\"modal-footer border-0\">
                                                                        <button type=\"button\" class=\"btn btn-primary py-2 px-4 me-4\" data-bs-dismiss=\"modal\" data-bs-toggle=\"modal\" data-bs-target=\"#edititem_check$i\" >確認</button>
                                                                        <button type=\"button\" class=\"btn btn-primary py-2 px-4\" onclick=\"$('button[data-bs-target=&quot;#edit_item$i&quot;]').click()\">取消</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class=\"modal fade\" id=\"edititem_check$i\" data-bs-backdrop=\"static\" data-bs-keyboard=\"false\" tabindex=\"-1\" aria-labelledby=\"staticBackdropLabel\" aria-hidden=\"true\" style=\"z-index:1090;\">
                                                            <div class=\"modal-dialog modal-dialog-centered modal-dialog-scrollable\">
                                                                <div class=\"modal-content\" style=\"background-color: #eee\">
                                                                    <div class=\"my-3 border-0 text-center\">
                                                                        <h4 class=\"modal-title primaryText fw-bold\">確定要更改商品的資料嗎?</h4>
                                                                    </div>
                                                                    <div class=\"text-center border-0 m-3\">
                                                                        <button type=\"submit\" form=\"item_edit$i\" class=\"btn btn-primary me-4 py-2 px-4\" data-bs-dismiss=\"modal\">確認</a>
                                                                        <button type=\"button\" class=\"btn btn-primary py-2 px-4\" data-bs-dismiss=\"modal\">取消</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- 刪除 -->
                                                        <div class=\"modal fade\" id=\"del_item$i\" data-bs-backdrop=\"static\" data-bs-keyboard=\"false\" tabindex=\"-1\" aria-labelledby=\"staticBackdropLabel\" aria-hidden=\"true\" style=\"z-index:1090;\">
                                                            <div class=\"modal-dialog modal-dialog-centered modal-dialog-scrollable\">
                                                                <div class=\"modal-content\" style=\"background-color: #eee\">
                                                                    <div class=\"my-3 border-0 text-center\">
                                                                        <h4 class=\"modal-title primaryText fw-bold\">確定要刪除商品的資料嗎?</h4>
                                                                    </div>
                                                                    <div class=\"text-center border-0 m-3\">
                                                                        <a href=\"check.php?type=del\" class=\"btn btn-primary me-4 py-2 px-4\" data-bs-dismiss=\"modal\">確認</a>
                                                                        <button type=\"button\" class=\"btn btn-primary py-2 px-4\" data-bs-dismiss=\"modal\">取消</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class=\"editItemBack position-absolute d-flex flex-column flex-xl-row justify-content-center justify-content-xl-around w-100 h-100 align-items-center px-2\" style=\"left:0px;top:0px;background-color:rgba(40,40,40,0.8);visibility:hidden;z-index:1080;\">
                                                            <!-- 更改/刪除鍵 -->
                                                            <button type=\"button\" class=\"btn btn-primary fw-bold mb-3 mb-xl-0\" data-bs-toggle=\"modal\" data-bs-target=\"#edit_item$i\" style=\"background-color:#0a9a05;height:2em;font-size:20px;\">edit</button>                                                
                                                            <button type=\"button\" class=\"btn btn-primary fw-bold\" data-bs-toggle=\"modal\" data-bs-target=\"#del_item$i\" style=\"background-color:#b6003b;height:2em;font-size:20px;\">delete</button>
                                                            
                                                        </div>";
                                                        echo "<div class=\"col\">
                                                        <div class=\"rounded-2 h-100 d-flex flex-column justify-content-between\" style=\"color:black\">";
                                                //若商品存在多張展示圖則用手動幻燈片展示
                                                if (count(explode(',', $m['img'])) > 1) {
                                                    $imgs = explode(",", $m["img"]);
                                                    echo "<a href=\"product_detail.php?item=$name\" class=\"text-decoration-none primary-text\">
                                                    <div id=\"carousel$x\" class=\"carousel slide carousel-dark  card-img-top\" data-bs-touch=\"false\" data-bs-interval=\"false\">
                                                        <div class=\"carousel-inner\">";
                                                    //將資料庫中第一張圖設為首圖
                                                        $z = 1;
                                                    foreach (array_values($imgs) as $y) {
                                                        echo "<div class=\"carousel-item" . ($z == 1 ? " active" : "") . "\">
                                                                <img src=\"$y\" class=\"d-block w-100\" alt=\"商品圖\">
                                                            </div>";
                                                        if ($z == 1) {
                                                            $z = NULL;
                                                        }
        
                                                    }
                                            //切換圖片
                                            echo "</div>
                                            <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#carousel$x\" data-bs-slide=\"prev\">
                                                <span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span>
                                                <span class=\"visually-hidden\">Previous</span>
                                            </button>
                                            <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#carousel$x\" data-bs-slide=\"next\">
                                                <span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span>
                                                <span class=\"visually-hidden\">Next</span>
                                            </button>
                                        </div>
                                    </a>";
                                        } else {
                                            echo "<a href=\"product_detail.php?item={$m["name"]}\" class=\"text-decoration-none\">
                                                    <img src=\"{$m["img"]}\" class=\"card-img-top\" alt=\"商品圖\">
                                                </a>";
                                                
                                        }
                                        echo "<div class=\"card-body\">
                                        <h5 class=\"card-title fw-bold itemName\">{$m["name"]}</h5>";
                                        //存在多商品選項(價格)
                                        $item_options= (isset($m["options"]) && $m["options"]!=NULL)?explode(',',$m["options"]):NULL;
                                        if($item_options!=NULL){
                                                $price=explode(",",$m["price"]);
                                                foreach($price as &$y) {
                                                    $y=(int)$y;
                                                    unset($y);
                                                };
                                                $lprice=min($price);
                                                $hprice=max($price);
                                                echo "<p class=\"card-text pb-2\">NT\$$lprice".((isset($hprice) && $hprice!=$lprice)?" - $hprice":'')."</p>";
                                        }else{
                                            echo "<p class=\"card-text pb-2\">NT\${$m["price"]}</p>";
                                        }
                                        echo "<div class=\"btnSet d-flex justify-content-between\">
                                                    <div class=\"modal fade modalInfo\" id=\"modal$x\" tabindex=\"-1\" aria-hidden=\"true\" style=\"z-index: 1090;\">
                                                        <div class=\"modal-dialog modal-dialog-centered mx-auto\">
                                                            <div class=\"modal-content bootstrap position-relative p-2\">
                                                                <div class=\"container open\">
                                                                    <button type=\"button\" class=\"btn-close position-absolute top-0 end-0\" data-bs-dismiss=\"modal\"></button>
                                                                    <div class=\"row gx-3 pt-3 pe-2 border-2 mx-auto\">
                                                                        <div class=\" col-12 col-lg-4 py-lg-2 position-relative p-1\">
                                        </div> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>";
                                                    
                                        echo "</div>    
                                                </div>";
                                                    $i++;
                                                    $x++;
                                        }
                                    }
                                ?>
                                    

                                </div>
                            <!-- </div> -->
                            </div>
                        </div>
                    </div>

<!--訂單管理-->
                    <div class="tab-pane" id="memberInfo3" role="tabpanel">
                        <div class="card-header">
                            <ul class="nav nav-fill nav-tabs card-header-tabs" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link primaryText active" data-bs-toggle="tab" data-bs-target="#trade1" type="button" role="tab">訂單待查核</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade2" type="button" role="tab">待出貨</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade3" type="button" role="tab">待收貨</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade4" type="button" role="tab">訂單完成</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link primaryText" data-bs-toggle="tab" data-bs-target="#trade5" type="button" role="tab">訂單不成立</button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content">
                        <?php  
                                $order=['訂單待查核','待出貨','待收貨','訂單已完成','訂單不成立'];
                                $count=1;
                                $j=0;
                                foreach($order as $x){
                                    $state=array_search($x,$order);
                                    $table=mysqli_query($link,"SELECT * FROM purchase_order WHERE state='$x' ORDER BY date DESC");
                                    echo "<div class=\"tab-pane". ($count==1?' show active':"")."\" id=\"trade$count\" role=\"tabpanel\">
                                            <div class=\"card-body mx-2\">
                                                <div class=\"card-text\">
                                                    <div class=\"accordion accordion-flush tradeinfo\">";
                                    if(mysqli_num_rows($table)>0){
                                        $i=0;
                                        while($m=mysqli_fetch_assoc($table)){
                                            $item_goods=explode(',',$m['item']);
                                            $item_class=$m['class'];
                                            $deliver=$m['deliver_way'];
                                            if($deliver=='超商'){
                                                if($m['cold_item']==1 && $m['cost']<2000){
                                                    $cost=$m['cost']+290;
                                                }else if($m['cold_item']==0 && $m['cost']<1500){
                                                    $cost=$m['cost']+120;
                                                }else{
                                                    $cost=$m['cost'];
                                                }
                                            }else if($deliver=='宅配'){
                                                if($m['cold_item']==1 && $m['cost']<2000){
                                                    $cost=$m['cost']+400;
                                                }else if($m['cold_item']==0 && $m['cost']<1500){
                                                    $cost=$m['cost']+180;
                                                }else{
                                                    $cost=$m['cost'];
                                                }
                                            }else{
                                                $cost=$m['cost'];
                                            }
                                            echo "<div class=\"accordion-item border-bottom\">
                                                    <button class=\"accordion-button d-flex align-items-stretch justify-content-between\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#term4_$i\" aria-expanded=\"false\">
                                                        <div class=\"h5 mb-2 d-flex flex-wrap\">
                                                            <div class=\"me-2\">
                                                                <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-clipboard2-check-fill\" viewBox=\"0 0 16 16\">
                                                                    <path d=\"M10 .5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5.5.5 0 0 1-.5.5.5.5 0 0 0-.5.5V2a.5.5 0 0 0 .5.5h5A.5.5 0 0 0 11 2v-.5a.5.5 0 0 0-.5-.5.5.5 0 0 1-.5-.5\"/>
                                                                    <path d=\"M4.085 1H3.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1h-.585q.084.236.085.5V2a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 2v-.5q.001-.264.085-.5m6.769 6.854-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708.708\"/>
                                                                </svg>
                                                                <span class=\"fw-bold\" style=\"opacity:0.7\">{$m['id']}</span>
                                                            </div>
                                                            <div class=\"me-2\">
                                                                <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-calendar-event-fill align-top ms-2\" viewBox=\"0 0 16 16\">
                                                                    <path d=\"M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2m-3.5-7h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5\"/>
                                                                </svg>
                                                                <span class=\"fw-bold\" style=\"opacity:0.7\">{$m['date']}</span> 
                                                            </div>
                                                            <div class=\"me-2\">
                                                                <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-currency-exchange align-top ms-2\" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                                    <path d=\"M0 5a5 5 0 0 0 4.027 4.905 6.5 6.5 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05q-.001-.07.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.5 3.5 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98q-.004.07-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5m16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0m-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674z\"/>
                                                                </svg>
                                                                <span class=\"fw-bold\" style=\"opacity:0.7\">$cost</span>
                                                            </div>
                                                            <div class=\"me-2\">
                                                                <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-person-circle\" viewBox=\"0 0 16 16\">
                                                                    <path d=\"M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0\"/>
                                                                    <path fill-rule=\"evenodd\" d=\"M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1\"/>
                                                                </svg>
                                                                <span class=\"fw-bold\" style=\"opacity:0.7\">{$m['buyer']}</span>
                                                            </div>
                                                        </div>
                                                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" fill=\"#543c26\" class=\"bi bi-caret-down-square-fill\" viewBox=\"0 0 16 16\" preserveAspectRatio=\"xMidYMid meet\">
                                                            <path d=\"M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4 4a.5.5 0 0 0-.374.832l4 4.5a.5.5 0 0 0 .748 0l4-4.5A.5.5 0 0 0 12 6z\"/>                                            
                                                        </svg>
                                                    </button>
                                                    <div id=\"term4_$i\" class=\"accordion-collapse collapse\" aria-labelledby=\"flush-headingOne\">
                                                        <div class=\"accordion-body px-4 border border-2 rounded-3\">
                                                            <div class=\"d-flex row\">
                                                                <div class=\"col-12 px-2 py-3 my-3\">
                                                                    <h5 class=\"text-center\">訂購商品</h5>
                                                                    <ul class=\"list-group list-group-flush\">
                                                                        <li class=\"list-group-item border-0\">
                                                                            <div class=\"row g-0 py-1 border-bottom border-2 fw-bold\">
                                                                                <div class=\"col-9 ps-3\">商品</div>
                                                                                <div class=\"col-3 ps-3\">數量</div>
                                                                            </div>
                                                                        </li>
                                                                        <li class=\"list-group-item border-0\">
                                                                            <div class=\"card h-100 position-relative\">
                                                                                <div class=\"row g-0\">";
                                            
                                            $count1=0;
                                            foreach($item_goods as $unit){
                                                    $unitInfo=explode('_',$unit);
                                                    //選項標示替換
                                                    $unitInfo[0]=str_replace('"','-',$unitInfo[0]);
                                                    echo ($count1==0?"":"<div class=\"mx-auto\" style=\"width:98%;height:0.1rem;background-color:#ededed;\"></div>");
                                                    echo "<div class=\"row d-flex justify-content-between\">
                                                            <div class=\"col-9 border-end\">{$unitInfo[0]}</div>
                                                            <div class=\"col-3 text-center\">{$unitInfo[1]}</div>
                                                        </div>";
                                                    $count1++;
                                                
                                            }
                                        
                                            echo "
                                            </div>
                                        </div>
                                    </li>
                                    <div class=\"col-12 border-start text-end my-auto px-2 total\">
                                        <span class=\"fw-bold\">總額NT $$cost</span>
                                    </div>
                                </ul>
                            </div>
                            <div class=\"col-6 px-2 py-3\">
                                <h5 class=\"text-center\">訂購人</h5>
                                <ul class=\"list-group list-unstyled my-3\" style=\"padding-left:4rem;\">
                                    <li class=\"px-1 py-2\">
                                        <span class=\"me-2\"><b class=\"me-1\">姓名</b>{$m['buyer']}</span>
                                    </li>
                                    <li class=\"p-1\">
                                        <span><b class=\"me-1\">付款方式</b>$deliver</span>
                                    </li>
                                    <li class=\"p-1\">
                                        <span><b class=\"me-1\">備註</b>".(($m['note']==NULL)?"無":$m['note'])."</span>
                                    </li>
                                </ul>
                            </div>
                            <div class=\"col-6 px-2 py-3\">
                                <h5 class=\"text-center\">收件人</h5>
                                <ul class=\"list-group list-unstyled my-3 px-3\" style=\"padding-left:4rem;\">
                                    <li class=\"px-1 py-2\">
                                        <span><b class=\"me-1\">姓名</b>{$m['receiver']}</span>
                                    </li>
                                    <li class=\"px-1 py-2\">
                                        <span><b class=\"me-1\">連絡電話</b>{$m['receiver_phone']}</span>
                                    </li>
                                </ul>
                            </div>";
                                            echo (($x=='訂單待查核' || $x=='待出貨')?"
                                                <div class=\"w-100 text-end\">
                                                    <div class=\"modal-footer border-0\">
                                                        <button type=\"button\" class=\"btn\" data-bs-toggle=\"modal\" data-bs-target=\"#buyProgress$j\">
                                                            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"30\" height=\"30\" fill=\"#543c26\" class=\"bi bi-check-square-fill\" viewBox=\"0 0 16 16\">
                                                                <path d=\"M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm10.03 4.97a.75.75 0 0 1 .011 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.75.75 0 0 1 1.08-.022z\"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                
                                                    <div class=\"modal fade\" id=\"buyProgress$j\" data-bs-backdrop=\"static\" data-bs-keyboard=\"false\" tabindex=\"-1\" aria-labelledby=\"staticBackdropLabel\" aria-hidden=\"true\" style=\"z-index:1090;\">
                                                        <div class=\"modal-dialog modal-dialog-centered modal-dialog-scrollable\">
                                                            <div class=\"modal-content\" style=\"background-color: #eee\">
                                                                <div class=\"my-3 border-0 text-center\">
                                                                    <h4 class=\"modal-title primaryText fw-bold\">確定訂單進入下一流程嗎?</h4>
                                                                </div>
                                                                <div class=\"text-center border-0 m-3\">
                                                                    <button type=\"button\" class=\"btn btn-primary me-4 py-2 px-4\" data-bs-dismiss=\"modal\" onclick='sessionStorage.setItem(\"scrollY\", scrollY);location.assign(\"check.php?type=progress&id=".$m['id']."&state=$state\");'>確認</button>
                                                                    <button type=\"button\" class=\"btn btn-primary py-2 px-4\" data-bs-dismiss=\"modal\">取消</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>":"");
                                                echo (($x=='待收貨')?"
                                                <div class=\"w-100 text-end\">
                                                    <div class=\"modal-footer border-0\">
                                                        <button type=\"button\" class=\"btn\" data-bs-toggle=\"modal\" data-bs-target=\"#buySuccess$j\">
                                                            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"30\" height=\"30\" fill=\"#543c26\" class=\"bi bi-check-square-fill\" viewBox=\"0 0 16 16\">
                                                                <path d=\"M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm10.03 4.97a.75.75 0 0 1 .011 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.75.75 0 0 1 1.08-.022z\"/>
                                                            </svg>
                                                        </button>
                                                        <button type=\"button\" class=\"btn\" data-bs-toggle=\"modal\" data-bs-target=\"#buyFail$j\">
                                                            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"30\" height=\"30\" fill=\"#543c26\" class=\"bi bi-x-square-fill\" viewBox=\"0 0 16 16\">
                                                                <path d=\"M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708\"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                
                                                    <div class=\"modal fade\" id=\"buySuccess$j\" data-bs-backdrop=\"static\" data-bs-keyboard=\"false\" tabindex=\"-1\" aria-labelledby=\"staticBackdropLabel\" aria-hidden=\"true\" style=\"z-index:1090;\">
                                                        <div class=\"modal-dialog modal-dialog-centered modal-dialog-scrollable\">
                                                            <div class=\"modal-content\" style=\"background-color: #eee\">
                                                                <div class=\"my-3 border-0 text-center\">
                                                                    <h4 class=\"modal-title primaryText fw-bold\">確定訂單完成嗎?</h4>
                                                                </div>
                                                                <div class=\"text-center border-0 m-3\">
                                                                    <button type=\"button\" class=\"btn btn-primary me-4 py-2 px-4\" data-bs-dismiss=\"modal\" onclick='sessionStorage.setItem(\"scrollY\", scrollY);location.assign(\"check.php?type=progress&id={$m['id']}&state=2\");'>確認</a>
                                                                    <button type=\"button\" class=\"btn btn-primary py-2 px-4\" data-bs-dismiss=\"modal\">取消</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class=\"modal fade\" id=\"buyFail$j\" data-bs-backdrop=\"static\" data-bs-keyboard=\"false\" tabindex=\"-1\" aria-labelledby=\"staticBackdropLabel\" aria-hidden=\"true\" style=\"z-index:1090;\">
                                                        <div class=\"modal-dialog modal-dialog-centered modal-dialog-scrollable\">
                                                            <div class=\"modal-content\" style=\"background-color: #eee\">
                                                                <div class=\"my-3 border-0 text-center\">
                                                                    <h4 class=\"modal-title primaryText fw-bold\">確定訂單有誤未完成嗎?</h4>
                                                                </div>
                                                                <div class=\"text-center border-0 m-3\">
                                                                    <button type=\"button\" class=\"btn btn-primary me-4 py-2 px-4\" data-bs-dismiss=\"modal\" onclick='sessionStorage.setItem(\"scrollY\", scrollY);location.assign(\"check.php?type=progress&id={$m['id']}&state=3\");'>確認</a>
                                                                    <button type=\"button\" class=\"btn btn-primary py-2 px-4\" data-bs-dismiss=\"modal\" >取消</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>":"");
                        echo "</div>
                    </div>
                </div>
            </div>";
                                            $i++;
                                            $j++;
                                        }
                                            
                                            
                                        
                                    }else{
                                        echo "<span class=\"fw-bold\" style=\"opacity:0.7\">暫無資料</span>";
                                    }
                                    echo "</div>                                                           
                                        </div>
                                    </div>
                                </div>";
                                    
                                    $count++;
                                };
                            ?>
                        </div>
                    </div>