<?php

declare(strict_types=1);

use Walu\Bridge\Laravel\Console\Command as WaluConsoleCommand;
use Walu\Bridge\Laravel\Contracts\Cache\Factory as WaluCacheFactory;
use Walu\Bridge\Laravel\Contracts\Cache\Repository as WaluCacheRepository;
use Walu\Bridge\Laravel\Contracts\Config\Repository as WaluConfigRepository;
use Walu\Bridge\Laravel\Contracts\Container\BindingResolutionException as WaluBindingResolutionException;
use Walu\Bridge\Laravel\Contracts\Container\Container as WaluContainerContract;
use Walu\Bridge\Laravel\Contracts\Foundation\Application as WaluApplicationContract;
use Walu\Bridge\Laravel\Contracts\Support\Arrayable as WaluArrayable;
use Walu\Bridge\Laravel\Contracts\Support\Jsonable as WaluJsonable;
use Walu\Bridge\Laravel\Support\Arr as WaluArr;
use Walu\Bridge\Laravel\Support\Collection as WaluCollection;
use Walu\Bridge\Laravel\Support\Facades\App as WaluFacadeApp;
use Walu\Bridge\Laravel\Support\Facades\Auth as WaluFacadeAuth;
use Walu\Bridge\Laravel\Support\Facades\Cache as WaluFacadeCache;
use Walu\Bridge\Laravel\Support\Facades\Config as WaluFacadeConfig;
use Walu\Bridge\Laravel\Support\Facades\DB as WaluFacadeDB;
use Walu\Bridge\Laravel\Support\Facades\Facade as WaluFacade;
use Walu\Bridge\Laravel\Support\Facades\Http as WaluFacadeHttp;
use Walu\Bridge\Laravel\Support\Facades\Log as WaluFacadeLog;
use Walu\Bridge\Laravel\Support\Facades\Request as WaluFacadeRequest;
use Walu\Bridge\Laravel\Support\Facades\Response as WaluFacadeResponse;
use Walu\Bridge\Laravel\Support\Facades\Route as WaluFacadeRoute;
use Walu\Bridge\Laravel\Support\Facades\Session as WaluFacadeSession;
use Walu\Bridge\Laravel\Support\Facades\View as WaluFacadeView;
use Walu\Bridge\Laravel\Support\ServiceProvider as WaluServiceProvider;
use Walu\Bridge\Laravel\Support\Str as WaluStr;
use Walu\Core\App as WaluApp;
use Walu\Core\Container as WaluContainer;
use Walu\Core\Request as WaluRequest;
use Walu\Core\Response as WaluResponse;
use Walu\Bridge\Spatie\LaravelData\Data as WaluSpatieData;
use Walu\Bridge\Laravel\Validation\ValidationException as WaluValidationException;
use Walu\Bridge\Laravel\Mail\PendingMail as WaluPendingMail;
use Walu\Bridge\Laravel\Mail\SentMessage as WaluSentMessage;
use Walu\Bridge\Laravel\Auth\Access\Response as WaluGateResponse;
use Walu\Core\Exceptions\AuthorizationException as WaluAuthorizationException;

$aliases = [
    'Spatie\\LaravelData\\Data' => WaluSpatieData::class,
    'Illuminate\\Contracts\\Container\\Container' => WaluContainerContract::class,
    'Illuminate\\Contracts\\Container\\BindingResolutionException' => WaluBindingResolutionException::class,
    'Illuminate\\Contracts\\Foundation\\Application' => WaluApplicationContract::class,
    'Illuminate\\Contracts\\Config\\Repository' => WaluConfigRepository::class,
    'Illuminate\\Contracts\\Cache\\Repository' => WaluCacheRepository::class,
    'Illuminate\\Contracts\\Cache\\Factory' => WaluCacheFactory::class,
    'Illuminate\\Contracts\\Support\\Arrayable' => WaluArrayable::class,
    'Illuminate\\Contracts\\Support\\Jsonable' => WaluJsonable::class,
    'Illuminate\\Support\\ServiceProvider' => WaluServiceProvider::class,
    'Illuminate\\Support\\Facades\\Facade' => WaluFacade::class,
    'Illuminate\\Support\\Facades\\App' => WaluFacadeApp::class,
    'Illuminate\\Support\\Facades\\Cache' => WaluFacadeCache::class,
    'Illuminate\\Support\\Facades\\Config' => WaluFacadeConfig::class,
    'Illuminate\\Support\\Facades\\DB' => WaluFacadeDB::class,
    'Illuminate\\Support\\Facades\\Http' => WaluFacadeHttp::class,
    'Illuminate\\Support\\Facades\\Log' => WaluFacadeLog::class,
    'Illuminate\\Support\\Facades\\Route' => WaluFacadeRoute::class,
    'Illuminate\\Support\\Facades\\Request' => WaluFacadeRequest::class,
    'Illuminate\\Support\\Facades\\Response' => WaluFacadeResponse::class,
    'Illuminate\\Support\\Facades\\Session' => WaluFacadeSession::class,
    'Illuminate\\Support\\Facades\\View' => WaluFacadeView::class,
    'Illuminate\\Support\\Facades\\Auth' => WaluFacadeAuth::class,
    'Illuminate\\Support\\Collection' => WaluCollection::class,
    'Illuminate\\Support\\Str' => WaluStr::class,
    'Illuminate\\Support\\Arr' => WaluArr::class,
    'Illuminate\\Container\\Container' => WaluContainer::class,
    'Illuminate\\Foundation\\Application' => WaluApp::class,
    'Illuminate\\Http\\Request' => WaluRequest::class,
    'Illuminate\\Http\\Response' => WaluResponse::class,
    'Illuminate\\Console\\Command' => WaluConsoleCommand::class,
    'Illuminate\\Validation\\ValidationException' => WaluValidationException::class,
    'Illuminate\\Mail\\PendingMail' => WaluPendingMail::class,
    'Illuminate\\Mail\\SentMessage' => WaluSentMessage::class,
    'Illuminate\\Auth\\Access\\Response' => WaluGateResponse::class,
    'Illuminate\\Auth\\Access\\AuthorizationException' => WaluAuthorizationException::class,
];

foreach ($aliases as $alias => $target) {
    if (! class_exists($alias) && ! interface_exists($alias)) {
        class_alias($target, $alias);
    }
}
