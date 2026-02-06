import React from 'react';
import { createRoot } from 'react-dom/client';
import { ReactPanel } from './panel';

export const mountReact = () => {
  const el = document.getElementById('react-root');
  if (!el) return;

  const root = createRoot(el);
  root.render(<ReactPanel />);
};
