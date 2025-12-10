@extends('admin.layouts.auth.index')
            <div class="css-main-container-table css-admin-background">
                <div class="css-main-container-td">
                    <span class="css-admin-auth-vertical-position-mobile">
                        <div class="css-main-container-table css-main-curtain-03">
                            <div class="css-main-container-td">
                                <div class="css-admin-auth">
                                    <div class="css-admin-auth-wrapper">
                                        <div class="css-admin-auth-login-card">
                                            <!-- Левая часть (десктоп), сверху (мобайл) -->
                                            <div class="css-admin-auth-left-block">
                                                <div class="css-main-container-table">
                                                    <div class="css-main-container-td css-main-align-center-important">
                                                        <div class="css-admin-auth-image-placeholder">
                                                        </div>
                                                        <hr class="css-admin-auth-separator">
                                                        <div class="css-admin-auth-engineer-block css-admin-auth-engineer-desktop css-admin-auth-desktop">
                                                            <div class="css-main-container-table">
                                                                <div class="css-main-container-td css-main-align-center-important">
                                                                    <div class="css-admin-auth-engineer-photo"></div>
                                                                    <div class="css-admin-auth-eng-info">
                                                                        <div class="css-admin-auth-eng-title">@lang('auth.engeneer'):</div>
                                                                        <div class="css-admin-auth-eng-name">Имя Фамилия</div>
                                                                        <div class="css-admin-auth-eng-mail">mymail@mail.com</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="css-admin-auth-footer-text css-admin-auth-desktop">
                                                            © ООО «БИЗНЕСПРЕСС», АО «РОСБИЗНЕСКОНСАЛТИНГ», 1995–2025.  
                                                            Сообщения и материалы информационного агентства «РБК»
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Правая часть -->
                                            <div class="css-admin-auth-right-block">
                                                <div class="css-main-container-table">
                                                    <div class="css-main-container-td css-main-align-center-important">
                                                <form>
                                                    <label class="css-admin-auth-label">@lang('auth.login'):</label>
                                                    <input class="css-admin-auth-field" type="text" placeholder="@lang('auth.phoneormail')">

                                                    <label class="css-admin-auth-label">@lang('auth.pass'):</label>
                                                    <input class="css-admin-auth-field" type="password" placeholder="A-z, 0-9, @#$!%?^&*-+=:;{}">

                                                    <label class="css-admin-auth-checkbox">
                                                        <input type="checkbox">
                                                        <span>@lang('auth.store')</span>
                                                    </label>

                                                    <button class="css-admin-auth-btn">@lang('auth.signin')</button>
                                                </form>
                                                </div>
                                                </div>
                                            </div>
                                                        
                                            <div class="css-admin-auth-engineer-block css-admin-auth-engineer-desktop css-admin-auth-padding-vertical-40 css-admin-auth-mobile">
                                                <div class="css-main-container-table">
                                                    <div class="css-main-container-td css-main-align-center-important">
                                                        <div class="css-admin-auth-engineer-photo"></div>
                                                            <div class="css-admin-auth-eng-info">
                                                                <div class="css-admin-auth-eng-title">@lang('auth.engeneer'):</div>
                                                                <div class="css-admin-auth-eng-name">Имя Фамилия</div>
                                                                <div class="css-admin-auth-eng-mail">mymail@mail.com</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <span class="css-admin-auth-footer-text css-admin-auth-padding-vertical-40 css-admin-auth-mobile">
                                                    © ООО «БИЗНЕСПРЕСС», АО «РОСБИЗНЕСКОНСАЛТИНГ»,  1995–2025. Сообщения и материалы информационного агентства «РБК»
                                                </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </span>
                </div>
            </div>