import { MotionConfig, motion } from 'motion/react';
import { useState } from 'react';
import { createRoot } from 'react-dom/client';

function Comparison({ before, after }: { before: string; after: string }) {
    const [value, setValue] = useState(50);
    return <MotionConfig reducedMotion="user">
        <div className="comparison">
            <img src={after} alt="Vehicle after workshop service" loading="lazy" />
            <motion.img src={before} alt="Vehicle before workshop service" loading="lazy" animate={{ clipPath: 'inset(0 ' + (100 - value) + '% 0 0)' }} transition={{ duration: .12 }}/>
        </div>
        <label className="field">Before and after comparison<input className="comparison-control" type="range" min="0" max="100" value={value} onChange={(event) => setValue(Number(event.target.value))} /></label>
    </MotionConfig>;
}

export function mountComparison(container: HTMLElement, before: string, after: string) {
    createRoot(container).render(<Comparison before={before} after={after}/>);
}
