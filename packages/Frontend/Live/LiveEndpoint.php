<?php

namespace Synic\Packages\Frontend\Live;

use Synic\Core\Http\Response;

/** Secure server-side Live action and model-binding dispatcher. */
final class LiveEndpoint
{
    public function __construct(private LiveRegistry $registry, private LiveSigner $signer) {}

    public function dispatch(array $payload): Response
    {
        $alias = (string)($payload['component'] ?? '');
        $state = is_array($payload['state'] ?? null) ? $payload['state'] : [];
        $updates = is_array($payload['updates'] ?? null) ? $payload['updates'] : [];
        $signature = (string)($payload['signature'] ?? '');
        if (!$this->signer->valid($alias, $state, $signature)) return Response::json(['ok'=>false,'error'=>'Invalid live state signature.'],419);

        try {
            $component = $this->registry->resolve($alias);
            $component->hydrate($state);
            if ($updates) $component->sync($updates);
            $action = (string)($payload['action'] ?? '');
            if ($action !== '') $component->dispatch($action, (array)($payload['arguments'] ?? []));
            $snapshot = $component->snapshot();
            $snapshot['signature'] = $this->signer->sign($alias, $snapshot['state']);
            $snapshot['component'] = $alias;
            $snapshot['ok'] = true;
            return Response::json($snapshot);
        } catch (\InvalidArgumentException $e) {
            return Response::json(['ok'=>false,'error'=>'Live validation failed.','errors'=>json_decode($e->getMessage(),true) ?: ['state'=>[$e->getMessage()]]],422);
        } catch (\Throwable $e) {
            return Response::json(['ok'=>false,'error'=>$e->getMessage()],400);
        }
    }
}
