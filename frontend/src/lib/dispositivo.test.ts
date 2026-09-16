import { describe, expect, it } from 'vite-plus/test';
import { nomeDoDispositivo } from '@/lib/dispositivo';

describe('nomeDoDispositivo', () => {
    it('names the browser and the operating system', () => {
        expect(
            nomeDoDispositivo(
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0 Safari/537.36',
            ),
        ).toBe('Chrome no Windows');
    });

    it('recognizes Edge before Chrome and an iPhone before Mac', () => {
        expect(nomeDoDispositivo('Chrome/128.0 Safari/537.36 Edg/128.0')).toBe(
            'Edge',
        );
        expect(
            nomeDoDispositivo(
                'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Safari/604.1',
            ),
        ).toBe('Safari no iPhone');
    });

    it('is empty for an unknown user agent', () => {
        expect(nomeDoDispositivo('curl/8.0')).toBe('');
    });
});
